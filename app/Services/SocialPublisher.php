<?php

namespace App\Services;

use App\Models\SocialPost;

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
            'instagram' => ! $this->meta->isConnected()
                    ? 'Instagram: not connected — Connect in Integrations.'
                    : ($isReel && ! $videoUrl
                        ? 'Instagram Reel: a video is required.'
                        : (! $isReel && ! $imageUrl
                            ? 'Instagram: an image is required.'
                            : (! $this->meta->igUserId()
                                ? 'Instagram: no Business account linked to your Page — link it in Meta, then disconnect & reconnect.'
                                : ($isReel
                                    ? 'Instagram Reel: upload/processing failed or timed out — make sure the video is MP4, 3–90s, 9:16, and try Publish again.'
                                    : 'Instagram: publish was rejected — check permissions / App Review & that the IG account is a Business/Creator account.')))),
            'facebook'  => ! $this->meta->isConnected()
                    ? 'Facebook: not connected — Connect in Integrations.'
                    : (! $this->meta->pageId()
                        ? 'Facebook: no Page found — disconnect & reconnect and grant Page access.'
                        : ($isReel && ! $videoUrl
                            ? 'Facebook Reel: a video is required.'
                            : ($isReel
                                ? 'Facebook Reel: upload was rejected — check pages_manage_posts / App Review and that the video is MP4, 9:16.'
                                : 'Facebook: publish was rejected — check pages_manage_posts permission / App Review.'))),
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
}
