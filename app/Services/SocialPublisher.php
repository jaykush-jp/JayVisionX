<?php

namespace App\Services;

use App\Models\SocialPost;
use Illuminate\Support\Str;

class SocialPublisher
{
    public function __construct(
        private GoogleBusinessProfileService $gbp,
        private MetaGraphService $meta,
        private LinkedInService $linkedin,
    ) {}

    /**
     * Push a post to each selected channel. Channels that aren't connected are
     * skipped; if nothing publishes the post is marked failed so it stays
     * actionable.
     */
    public function publish(SocialPost $post): void
    {
        $imageUrl = $post->image ? asset('storage/' . $post->image) : null;
        $videoUrl = $post->video ? asset('storage/' . $post->video) : null;
        $isReel   = $post->is_reel;
        $caption  = $post->caption; // styled body + hashtags
        $ids      = $post->external_ids ?: [];
        $any      = false;
        $errors   = [];

        foreach ($post->platforms as $platform) {
            $id = match ($platform) {
                'google'    => $this->gbp->createPost($caption, $imageUrl),
                'facebook'  => $isReel
                    ? $this->meta->createFacebookReel($caption, $videoUrl)
                    : $this->meta->createFacebookPost($caption, $imageUrl),
                'instagram' => $isReel
                    ? $this->meta->createInstagramReel($caption, $videoUrl)
                    : $this->meta->createInstagramPost($caption, $imageUrl),
                'linkedin'  => $this->linkedin->createPost($caption, $imageUrl),
                default     => null,
            };
            if ($id) {
                $ids[$platform] = $id;
                $any = true;
            } else {
                $errors[] = $this->reason($platform, $imageUrl, $isReel, $videoUrl);
            }
        }

        $post->update([
            'external_ids' => $ids,
            'status'       => $any ? 'published' : 'failed',
            'error'        => $errors ? implode(' ', $errors) : null,
        ]);
    }

    /** A specific, actionable reason why a platform didn't publish. */
    public function reason(string $platform, ?string $imageUrl, bool $isReel = false, ?string $videoUrl = null): string
    {
        return match ($platform) {
            'instagram' => $this->instagramReason($imageUrl, $isReel, $videoUrl),
            'facebook'  => $this->facebookReason($imageUrl, $isReel, $videoUrl),
            'google'    => ! $this->gbp->isConnected()
                    ? 'Google: not connected — Connect in Integrations.'
                    : 'Google: business location not linked yet.',
            'linkedin'  => ! $this->linkedin->isConnected()
                    ? 'LinkedIn: not connected — Connect in Integrations.'
                    : (! $this->linkedin->personUrn()
                        ? 'LinkedIn: profile not detected — disconnect & reconnect (needs openid + profile scopes).'
                        : 'LinkedIn: publish was rejected — check the "Share on LinkedIn" product & w_member_social scope.'),
            default     => ucfirst($platform) . ': publish failed.',
        };
    }

    /** Why an Instagram publish didn't go through, most specific cause first. */
    private function instagramReason(?string $imageUrl, bool $isReel, ?string $videoUrl): string
    {
        if (! $this->meta->isConnected()) {
            return 'Instagram: not connected — Connect in Integrations.';
        }
        if ($isReel && ! $videoUrl) {
            return 'Instagram Reel: a video is required.';
        }
        if (! $isReel && ! $imageUrl) {
            return 'Instagram: an image is required.';
        }
        if (! $this->meta->igUserId()) {
            return 'Instagram: no Business account linked to your Page — link it in Meta, then disconnect & reconnect.';
        }
        if ($notice = self::localUrlNotice($isReel ? $videoUrl : $imageUrl)) {
            return 'Instagram: ' . $notice;
        }

        return $isReel
            ? 'Instagram Reel: upload/processing failed or timed out. ' . $this->metaDetail('make sure the video is MP4, 3–90s, 9:16, and try Publish again.')
            : 'Instagram: publish was rejected. ' . $this->metaDetail('check permissions / App Review & that the IG account is a Business/Creator account.');
    }

    /** Why a Facebook publish didn't go through, most specific cause first. */
    private function facebookReason(?string $imageUrl, bool $isReel, ?string $videoUrl): string
    {
        if (! $this->meta->isConnected()) {
            return 'Facebook: not connected — Connect in Integrations.';
        }
        if (! $this->meta->pageId()) {
            return 'Facebook: no Page found — disconnect & reconnect and grant Page access.';
        }
        if ($isReel && ! $videoUrl) {
            return 'Facebook Reel: a video is required.';
        }
        if ($notice = self::localUrlNotice($isReel ? $videoUrl : $imageUrl)) {
            return 'Facebook: ' . $notice;
        }

        return $isReel
            ? 'Facebook Reel: upload was rejected. ' . $this->metaDetail('check pages_manage_posts / App Review and that the video is MP4, 9:16.')
            : 'Facebook: publish was rejected. ' . $this->metaDetail('check pages_manage_posts permission / App Review.');
    }

    /** Prefer the exact Graph API error; fall back to the generic hint. */
    private function metaDetail(string $fallback): string
    {
        $err = $this->meta->lastError();

        return $err ? 'Meta said: ' . Str::limit($err, 180) : $fallback;
    }

    /**
     * Instagram/Facebook download the media from a PUBLIC URL, so a localhost,
     * private-network or *.test/.local address can never be reached by Meta.
     * Returns an explanatory notice for such URLs, or null when the URL is public.
     */
    public static function localUrlNotice(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($host === '') {
            return null;
        }

        $ip        = filter_var($host, FILTER_VALIDATE_IP);
        $privateIp = $ip && ! filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        $isLocal   = $host === 'localhost'
            || str_ends_with($host, '.localhost')
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.test')
            || $privateIp;

        if (! $isLocal) {
            return null;
        }

        return 'the media URL (' . $url . ') is not publicly reachable, so Meta cannot download it. '
            . 'Publishing only works from your live domain — set APP_URL to your public site (e.g. https://jayvisionx.in) and publish from there.';
    }
}
