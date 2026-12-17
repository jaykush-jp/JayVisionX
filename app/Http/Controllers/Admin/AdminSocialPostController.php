<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialPost;
use App\Support\ImageUploader;
use App\Services\GoogleBusinessProfileService;
use App\Services\LinkedInService;
use App\Services\MetaGraphService;
use App\Services\SocialPublisher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSocialPostController extends Controller
{
    public function index(GoogleBusinessProfileService $gbp, MetaGraphService $meta, LinkedInService $linkedin)
    {
        $posts = SocialPost::latest()->paginate(10);
        $connections = [
            'google'    => $gbp->isConnected(),
            'facebook'  => $meta->isConnected(),
            'instagram' => $meta->isConnected(),
            'linkedin'  => $linkedin->isConnected(),
        ];

        return view('admin.posts.index', compact('posts', 'connections'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'body'         => 'required|string',
            'hashtags'     => 'nullable|string|max:2000',
            'location'     => 'nullable|string|max:120',
            'platforms'    => 'required|array|min:1',
            'platforms.*'  => 'in:google,facebook,instagram,linkedin',
            'post_type'    => 'nullable|in:post,reel',
            'images'       => 'nullable|array|max:10',
            'images.*'     => 'image|mimes:png,jpg,jpeg,webp|max:4096',
            'video'        => 'nullable|file|mimes:mp4,mov,m4v|max:204800', // 200 MB
            'scheduled_at' => 'nullable|date',
            'action'       => 'required|in:draft,publish,schedule',
        ], [
            'images.max'   => 'You can upload up to 10 images at once.',
            'images.*.image' => 'Each file must be an image (PNG, JPG or WebP).',
            'video.mimes'  => 'Reel video must be an MP4 or MOV file.',
            'video.max'    => 'Reel video must be 200 MB or smaller.',
        ]);

        $postType = ($data['post_type'] ?? 'post') === 'reel' ? 'reel' : 'post';

        // A Reel needs a video (Facebook/Instagram publish it as video, not image).
        if ($postType === 'reel' && ! $request->hasFile('video')) {
            return back()->withInput()->withErrors([
                'video' => 'Please upload a video for the Reel (MP4 or MOV).',
            ]);
        }

        // Scheduling needs a real, future time. The picker is in IST; store it as UTC.
        $scheduledAt = null;
        if ($data['action'] === 'schedule') {
            if (empty($data['scheduled_at'])) {
                return back()->withInput()->withErrors([
                    'scheduled_at' => 'Please choose a date & time to schedule the post.',
                ]);
            }
            $when = Carbon::parse($data['scheduled_at'], SocialPost::TIMEZONE);
            if ($when->isPast()) {
                return back()->withInput()->withErrors([
                    'scheduled_at' => 'Scheduled time must be in the future (times are in IST).',
                ]);
            }
            $scheduledAt = $when->clone()->utc();
        }

        $status = match ($data['action']) {
            'schedule' => 'scheduled',
            'publish'  => 'published',
            default    => 'draft',
        };

        // A Reel is one video → one post. A Post can carry several images, and
        // each image becomes its own post so they can be bulk-published/scheduled.
        $posts = [];
        if ($postType === 'reel') {
            $videoPath = $request->file('video')->store('social', 'public');
            $posts[] = $this->createPost($data, $postType, null, $videoPath, $status, $scheduledAt);
        } else {
            $images = $request->file('images', []);
            if (empty($images)) {
                $posts[] = $this->createPost($data, $postType, null, null, $status, $scheduledAt);
            } else {
                foreach ($images as $image) {
                    $imagePath = ImageUploader::store($image, 'social');
                    $posts[] = $this->createPost($data, $postType, $imagePath, null, $status, $scheduledAt);
                }
            }
        }

        if ($data['action'] === 'publish') {
            $publisher = app(SocialPublisher::class);
            foreach ($posts as $post) {
                $publisher->publish($post);
            }
        }

        $count = count($posts);
        $many  = $count > 1;

        return redirect()->route('admin.posts.index')->with('success', match ($data['action']) {
            'schedule' => $many ? "{$count} posts scheduled." : 'Post scheduled.',
            'publish'  => ($many ? "{$count} posts — publish attempted" : 'Publish attempted')
                            . ' — check each channel\'s status below.',
            default    => $many ? "{$count} drafts saved." : 'Post saved as draft.',
        });
    }

    /** Create one SocialPost row with the shared caption/platform settings. */
    private function createPost(array $data, string $postType, ?string $image, ?string $video, string $status, ?Carbon $scheduledAt): SocialPost
    {
        return SocialPost::create([
            'body'         => $data['body'],
            'hashtags'     => $this->normaliseHashtags($data['hashtags'] ?? null),
            'location'     => $data['location'] ?? null,
            'post_type'    => $postType,
            'image'        => $image,
            'video'        => $video,
            'platforms'    => $data['platforms'],
            'scheduled_at' => $scheduledAt,
            'status'       => $status === 'published' ? 'draft' : $status, // flipped to published only if a channel accepts it
            'created_by'   => session('admin_email'),
        ]);
    }

    public function publishNow($id, SocialPublisher $publisher)
    {
        $post = SocialPost::findOrFail($id);
        $publisher->publish($post);

        return back()->with('success', 'Publish attempted — see status.');
    }

    public function destroy($id, GoogleBusinessProfileService $gbp, MetaGraphService $meta, LinkedInService $linkedin)
    {
        $post = SocialPost::findOrFail($id);
        $ids  = $post->external_ids ?: [];
        $notes = [];

        // Remove from the channels it was published to.
        if (! empty($ids['facebook'])) {
            if (! $meta->deleteFacebookPost($ids['facebook'])) {
                $notes[] = 'Facebook post could not be removed automatically — delete it manually if needed.';
            }
        }
        if (! empty($ids['google'])) {
            $gbp->deletePost($ids['google']);
        }
        if (! empty($ids['linkedin'])) {
            if (! $linkedin->deletePost($ids['linkedin'])) {
                $notes[] = 'LinkedIn post could not be removed automatically — delete it manually if needed.';
            }
        }
        if (! empty($ids['instagram'])) {
            // Instagram Graph API does not allow deleting published posts.
            $notes[] = 'Instagram does not allow deleting posts via API — please remove it from the Instagram app.';
        }

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        if ($post->video) {
            Storage::disk('public')->delete($post->video);
        }
        $post->delete();

        $msg = 'Post deleted.';
        $msg .= $notes ? ' ' . implode(' ', $notes) : ($ids ? ' Removed from connected channels too.' : '');

        return back()->with('success', $msg);
    }

    /** Normalise hashtags to space-separated #tags. */
    private function normaliseHashtags(?string $raw): ?string
    {
        if (! $raw) {
            return null;
        }

        $tags = preg_split('/[\s,]+/', trim($raw), -1, PREG_SPLIT_NO_EMPTY);
        $tags = array_map(fn ($t) => '#' . ltrim($t, '#'), $tags);

        return implode(' ', $tags) ?: null;
    }
}
