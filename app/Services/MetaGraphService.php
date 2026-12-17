<?php

namespace App\Services;

use App\Models\Credential;
use App\Models\OauthToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Meta Graph API client — publishes to a Facebook Page and a linked
 * Instagram Business account.
 *
 * SAFE before App Review: methods check isConnected() and return null/false
 * until an OAuth token exists. Going live needs a Meta app with Business
 * Verification + App Review for pages/IG publishing, and an IG Business
 * account linked to the Page (see the plan).
 */
class MetaGraphService
{
    private ?OauthToken $token;
    private string $graph;
    private ?string $lastError = null;

    public function __construct()
    {
        $this->token = OauthToken::where('provider', 'meta')->first();
        $this->graph = 'https://graph.facebook.com/' . (Credential::get('meta.graph_version') ?: 'v21.0');
    }

    /** The exact Graph API error from the most recent failed call, if any. */
    public function lastError(): ?string
    {
        return $this->lastError;
    }

    /** Record & log a failed Graph response, then return null for the caller. */
    private function fail(string $context, \Illuminate\Http\Client\Response $res): null
    {
        $message = $res->json('error.message') ?: trim($res->body());
        $this->lastError = $message !== '' ? $message : null;
        Log::warning("Meta {$context} failed: " . ($res->body() !== '' ? $res->body() : '(empty response)'));

        return null;
    }

    public function isConfigured(): bool
    {
        return (bool) (Credential::get('meta.app_id') && Credential::get('meta.app_secret'));
    }

    public function isConnected(): bool
    {
        return $this->token !== null && ! empty($this->token->access_token);
    }

    public function accountLabel(): ?string
    {
        return $this->token?->account_label;
    }

    public function pageId(): ?string
    {
        return $this->token->meta['page_id'] ?? null;
    }

    public function igUserId(): ?string
    {
        return $this->token->meta['ig_user_id'] ?? null;
    }

    /** Page access token with leads_retrieval — env override, else OAuth token. */
    public function pageToken(): ?string
    {
        return Credential::get('meta.page_access_token')
            ?: ($this->token->meta['page_access_token'] ?? null)
            ?: $this->token?->access_token;
    }

    /**
     * Fetch a single Lead Ads lead by its id and normalise the field data.
     * @return array{name:?string,email:?string,phone:?string,raw:array}|null
     */
    public function fetchLead(string $leadgenId): ?array
    {
        $token = $this->pageToken();
        if (! $token) {
            return null;
        }

        try {
            $res = Http::get("{$this->graph}/{$leadgenId}", [
                'fields'       => 'field_data,created_time,ad_id,form_id',
                'access_token' => $token,
            ]);
            if (! $res->successful()) {
                Log::warning('Meta fetchLead failed: ' . $res->body());
                return null;
            }

            return $this->normaliseFields($res->json('field_data', []));
        } catch (\Throwable $e) {
            Log::warning('Meta fetchLead error: ' . $e->getMessage());
            return null;
        }
    }

    /** Pull recent leads for a Lead Ads form (manual sync). */
    public function listFormLeads(string $formId, int $limit = 50): array
    {
        $token = $this->pageToken();
        if (! $token) {
            return [];
        }

        try {
            $res = Http::get("{$this->graph}/{$formId}/leads", [
                'limit'        => $limit,
                'access_token' => $token,
            ]);

            return collect($res->json('data', []))
                ->map(fn ($l) => $this->normaliseFields($l['field_data'] ?? []) + ['id' => $l['id'] ?? null])
                ->all();
        } catch (\Throwable $e) {
            Log::warning('Meta listFormLeads error: ' . $e->getMessage());
            return [];
        }
    }

    /** Map Meta's field_data array to name/email/phone. */
    private function normaliseFields(array $fieldData): array
    {
        $map = [];
        foreach ($fieldData as $f) {
            $map[strtolower($f['name'] ?? '')] = $f['values'][0] ?? null;
        }

        return [
            'name'  => $map['full_name'] ?? $map['name'] ?? trim(($map['first_name'] ?? '') . ' ' . ($map['last_name'] ?? '')) ?: null,
            'email' => $map['email'] ?? null,
            'phone' => $map['phone_number'] ?? $map['phone'] ?? null,
            'raw'   => $map,
        ];
    }

    /** Publish to the connected Facebook Page. Returns remote post id or null. */
    public function createFacebookPost(string $body, ?string $imageUrl = null): ?string
    {
        if (! $this->isConnected()) {
            return null;
        }

        $pageId    = $this->token->meta['page_id'] ?? null;
        $pageToken = $this->token->meta['page_access_token'] ?? $this->token->access_token;
        if (! $pageId) {
            return null;
        }

        try {
            if ($imageUrl) {
                $res = Http::post("{$this->graph}/{$pageId}/photos", [
                    'url'          => $imageUrl,
                    'caption'      => $body,
                    'access_token' => $pageToken,
                ]);
            } else {
                $res = Http::post("{$this->graph}/{$pageId}/feed", [
                    'message'      => $body,
                    'access_token' => $pageToken,
                ]);
            }

            return $res->successful() ? ($res->json('id') ?? 'ok') : $this->fail('FB page post', $res);
        } catch (\Throwable $e) {
            Log::warning('Meta createFacebookPost failed: ' . $e->getMessage());
            return null;
        }
    }

    /** Delete a published Facebook Page post. Returns true on success. */
    public function deleteFacebookPost(string $postId): bool
    {
        if (! $this->isConnected()) {
            return false;
        }

        $pageToken = $this->token->meta['page_access_token'] ?? $this->token->access_token;

        try {
            $res = Http::delete("{$this->graph}/{$postId}?access_token=" . urlencode($pageToken));
            return $res->successful() && ($res->json('success') !== false);
        } catch (\Throwable $e) {
            Log::warning('Meta deleteFacebookPost failed: ' . $e->getMessage());
            return false;
        }
    }

    /** Publish to the linked Instagram Business account. Needs an image. */
    public function createInstagramPost(string $body, ?string $imageUrl = null): ?string
    {
        if (! $this->isConnected() || ! $imageUrl) {
            return null;
        }

        $igId = $this->token->meta['ig_user_id'] ?? null;
        $token = $this->token->meta['page_access_token'] ?? $this->token->access_token;
        if (! $igId) {
            return null;
        }

        try {
            $container = Http::post("{$this->graph}/{$igId}/media", [
                'image_url'    => $imageUrl,
                'caption'      => $body,
                'access_token' => $token,
            ]);
            $creationId = $container->json('id');
            if (! $creationId) {
                return $this->fail('IG media container', $container);
            }

            $publish = Http::post("{$this->graph}/{$igId}/media_publish", [
                'creation_id'  => $creationId,
                'access_token' => $token,
            ]);

            return $publish->successful() ? ($publish->json('id') ?? 'ok') : $this->fail('IG media publish', $publish);
        } catch (\Throwable $e) {
            Log::warning('Meta createInstagramPost failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Publish a Reel to the linked Instagram Business account. Needs a public
     * video URL. Video processing is async, so the media container is polled
     * until it reports FINISHED before publishing.
     */
    public function createInstagramReel(string $caption, ?string $videoUrl = null): ?string
    {
        if (! $this->isConnected() || ! $videoUrl) {
            return null;
        }

        $igId  = $this->token->meta['ig_user_id'] ?? null;
        $token = $this->token->meta['page_access_token'] ?? $this->token->access_token;
        if (! $igId) {
            return null;
        }

        @set_time_limit(180); // reel upload + processing can take a while

        try {
            $container = Http::post("{$this->graph}/{$igId}/media", [
                'media_type'   => 'REELS',
                'video_url'    => $videoUrl,
                'caption'      => $caption,
                'share_to_feed' => 'true',
                'access_token' => $token,
            ]);
            $creationId = $container->json('id');
            if (! $creationId) {
                return $this->fail('IG reel container', $container);
            }

            if (! $this->waitForContainer($creationId, $token)) {
                return null; // still processing or errored — caller reports a retry message
            }

            $publish = Http::post("{$this->graph}/{$igId}/media_publish", [
                'creation_id'  => $creationId,
                'access_token' => $token,
            ]);

            return $publish->successful() ? ($publish->json('id') ?? 'ok') : $this->fail('IG reel publish', $publish);
        } catch (\Throwable $e) {
            Log::warning('Meta createInstagramReel failed: ' . $e->getMessage());
            return null;
        }
    }

    /** Poll an IG media container until it is FINISHED (true) or fails/times out (false). */
    private function waitForContainer(string $creationId, string $token, int $attempts = 20, int $sleep = 3): bool
    {
        for ($i = 0; $i < $attempts; $i++) {
            sleep($sleep);
            try {
                $res  = Http::get("{$this->graph}/{$creationId}", [
                    'fields'       => 'status_code',
                    'access_token' => $token,
                ]);
                $code = $res->json('status_code');
                if ($code === 'FINISHED') {
                    return true;
                }
                if ($code === 'ERROR' || $code === 'EXPIRED') {
                    Log::warning("Meta IG container {$creationId} status: {$code}");
                    return false;
                }
            } catch (\Throwable $e) {
                Log::warning('Meta waitForContainer error: ' . $e->getMessage());
            }
        }

        return false; // timed out while still IN_PROGRESS
    }

    /**
     * Publish a Reel to the connected Facebook Page using the resumable
     * video_reels upload (hosted-file variant). Returns the reel's video id.
     */
    public function createFacebookReel(string $caption, ?string $videoUrl = null): ?string
    {
        if (! $this->isConnected() || ! $videoUrl) {
            return null;
        }

        $pageId    = $this->token->meta['page_id'] ?? null;
        $pageToken = $this->token->meta['page_access_token'] ?? $this->token->access_token;
        if (! $pageId) {
            return null;
        }

        @set_time_limit(180);

        try {
            // 1) Start an upload session.
            $start = Http::asForm()->post("{$this->graph}/{$pageId}/video_reels", [
                'upload_phase' => 'start',
                'access_token' => $pageToken,
            ]);
            $videoId   = $start->json('video_id');
            $uploadUrl = $start->json('upload_url');
            if (! $videoId || ! $uploadUrl) {
                return $this->fail('FB reel start', $start);
            }

            // 2) Upload the video from its public URL.
            $upload = Http::withHeaders([
                'Authorization' => 'OAuth ' . $pageToken,
                'file_url'      => $videoUrl,
            ])->post($uploadUrl);
            if (! $upload->successful()) {
                return $this->fail('FB reel upload', $upload);
            }

            // 3) Finish & publish.
            $finish = Http::asForm()->post("{$this->graph}/{$pageId}/video_reels", [
                'video_id'     => $videoId,
                'upload_phase' => 'finish',
                'video_state'  => 'PUBLISHED',
                'description'  => $caption,
                'access_token' => $pageToken,
            ]);

            return $finish->successful() ? $videoId : $this->fail('FB reel finish', $finish);
        } catch (\Throwable $e) {
            Log::warning('Meta createFacebookReel failed: ' . $e->getMessage());
            return null;
        }
    }
}
