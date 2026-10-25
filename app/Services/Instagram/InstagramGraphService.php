<?php

declare(strict_types=1);

namespace App\Services\Instagram;

use App\Enums\ApiErrorKind;
use App\Models\InstagramAccount;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class InstagramGraphService
{
    private function base(): string
    {
        return rtrim((string) config('instagram.graph_base', 'https://graph.instagram.com'), '/').'/'.config('instagram.graph_version', 'v23.0');
    }

    private function client(string $token): PendingRequest
    {
        return Http::withToken($token)
            ->acceptJson()
            ->timeout((int) config('instagram.http.timeout', 10))
            ->connectTimeout((int) config('instagram.http.connect_timeout', 5));
    }

    private function send(PendingRequest $req, string $method, string $url, array $data = []): array
    {
        $response = $method === 'get' ? $req->get($url, $data) : $req->post($url, $data);

        if ($response->failed()) {
            throw MetaApiException::fromResponse($response);
        }

        return $response->json() ?? [];
    }

    public function sendPrivateReply(InstagramAccount $a, string $commentId, array $message): array
    {
        return $this->send($this->client($a->access_token), 'post', "{$this->base()}/{$a->ig_user_id}/messages", [
            'recipient' => ['comment_id' => $commentId],
            'message' => $message,
        ]);
    }

    public function sendDirectMessage(InstagramAccount $a, string $igsid, array $message): array
    {
        return $this->send($this->client($a->access_token), 'post', "{$this->base()}/{$a->ig_user_id}/messages", [
            'recipient' => ['id' => $igsid],
            'message' => $message,
        ]);
    }

    public function replyToComment(InstagramAccount $a, string $commentId, string $text): array
    {
        return $this->send($this->client($a->access_token), 'post', "{$this->base()}/{$commentId}/replies", [
            'message' => $text,
        ]);
    }

    /**
     * Check if user follows the business account. Returns null if unknown.
     */
    public function isUserFollowBusiness(InstagramAccount $a, string $igsid): ?bool
    {
        try {
            $data = $this->send($this->client($a->access_token), 'get', "{$this->base()}/{$igsid}", [
                'fields' => 'is_user_follow_business,username,name',
            ]);

            return array_key_exists('is_user_follow_business', $data) ? (bool) $data['is_user_follow_business'] : null;
        } catch (MetaApiException $e) {
            if ($e->kind() === ApiErrorKind::Permission) {
                return null;
            }
            throw $e;
        }
    }

    public function listMedia(InstagramAccount $a, int $limit = 12, ?string $after = null): array
    {
        return $this->send($this->client($a->access_token), 'get', "{$this->base()}/me/media", array_filter([
            'fields' => 'id,caption,media_type,media_product_type,permalink,thumbnail_url,media_url,timestamp',
            'limit' => $limit,
            'after' => $after,
        ]));
    }

    public function getMedia(InstagramAccount $a, string $mediaId): array
    {
        return $this->send($this->client($a->access_token), 'get', "{$this->base()}/{$mediaId}", [
            'fields' => 'id,permalink,timestamp,media_product_type',
        ]);
    }

    public function subscribeWebhooks(InstagramAccount $a): array
    {
        return $this->send($this->client($a->access_token), 'post', "{$this->base()}/{$a->ig_user_id}/subscribed_apps", [
            'subscribed_fields' => implode(',', config('instagram.webhook_fields', ['comments', 'messages'])),
        ]);
    }

    public function refreshLongLivedToken(string $token): array
    {
        $response = Http::acceptJson()->timeout(10)->get(
            rtrim((string) config('instagram.graph_base', 'https://graph.instagram.com'), '/').'/refresh_access_token',
            [
                'grant_type' => 'ig_refresh_token',
                'access_token' => $token,
            ]
        );

        if ($response->failed()) {
            throw MetaApiException::fromResponse($response);
        }

        return $response->json() ?? [];
    }
}
