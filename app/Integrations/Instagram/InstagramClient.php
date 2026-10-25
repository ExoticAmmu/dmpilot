<?php

declare(strict_types=1);

namespace App\Integrations\Instagram;

use App\Integrations\Instagram\Contracts\InstagramClientInterface;
use App\Services\SettingsService;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

class InstagramClient implements InstagramClientInterface
{
    protected string $graphVersion;

    protected string $clientId;

    protected string $clientSecret;

    public function __construct(
        protected SettingsService $settings
    ) {
        $this->graphVersion = (string) Config::get('services.instagram.graph_version', 'v21.0');
        $this->clientId = (string) ($this->settings->get('instagram_client_id')
            ?: Config::get('services.instagram.client_id')
            ?: Config::get('instagram.app_id'));

        $this->clientSecret = (string) ($this->settings->get('instagram_client_secret')
            ?: Config::get('services.instagram.client_secret')
            ?: Config::get('instagram.app_secret'));
    }

    protected function http(): PendingRequest
    {
        return Http::timeout(15)->acceptJson();
    }

    public function exchangeCodeForToken(string $code, string $redirectUri): array
    {
        $response = $this->http()->asForm()->post('https://api.instagram.com/oauth/access_token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $redirectUri,
            'code' => $code,
        ]);

        if ($response->failed()) {
            throw new \RuntimeException('Failed to exchange Instagram OAuth code: '.$response->body());
        }

        return $response->json();
    }

    public function exchangeForLongLivedToken(string $shortLivedToken): array
    {
        $response = $this->http()->get("https://graph.instagram.com/{$this->graphVersion}/access_token", [
            'grant_type' => 'ig_exchange_token',
            'client_secret' => $this->clientSecret,
            'access_token' => $shortLivedToken,
        ]);

        if ($response->failed()) {
            throw new \RuntimeException('Failed to exchange long-lived token: '.$response->body());
        }

        return $response->json();
    }

    public function refreshLongLivedToken(string $accessToken): array
    {
        $response = $this->http()->get("https://graph.instagram.com/{$this->graphVersion}/refresh_access_token", [
            'grant_type' => 'ig_refresh_token',
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new \RuntimeException('Failed to refresh long-lived token: '.$response->body());
        }

        return $response->json();
    }

    public function getUserProfile(string $accessToken): array
    {
        $response = $this->http()->get("https://graph.instagram.com/{$this->graphVersion}/me", [
            'fields' => 'id,username,name,account_type,profile_picture_url,followers_count',
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new \RuntimeException('Failed to fetch Instagram user profile: '.$response->body());
        }

        return $response->json();
    }

    public function subscribeWebhooks(string $instagramAccountId, string $accessToken, array $fields = []): bool
    {
        $subscribedFields = ! empty($fields) ? implode(',', $fields) : 'messages,messaging_postbacks,messaging_seen,comments,mentions';

        $response = $this->http()->asForm()->post("https://graph.instagram.com/{$this->graphVersion}/{$instagramAccountId}/subscribed_apps", [
            'subscribed_fields' => $subscribedFields,
            'access_token' => $accessToken,
        ]);

        return $response->successful() && ($response->json('success') === true || $response->json('data.0.success') === true);
    }

    public function sendText(string $instagramAccountId, string $recipientId, string $text, string $accessToken): array
    {
        $response = $this->http()->post("https://graph.instagram.com/{$this->graphVersion}/{$instagramAccountId}/messages", [
            'recipient' => ['id' => $recipientId],
            'message' => ['text' => $text],
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new \RuntimeException('Failed to send Instagram DM: '.$response->body());
        }

        return $response->json();
    }

    public function sendPrivateReply(string $instagramAccountId, string $commentId, string $text, string $accessToken): array
    {
        $response = $this->http()->post("https://graph.instagram.com/{$this->graphVersion}/{$instagramAccountId}/messages", [
            'recipient' => ['comment_id' => $commentId],
            'message' => ['text' => $text],
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new \RuntimeException('Failed to send private reply: '.$response->body());
        }

        return $response->json();
    }

    public function replyToComment(string $commentId, string $message, string $accessToken): array
    {
        $response = $this->http()->post("https://graph.instagram.com/{$this->graphVersion}/{$commentId}/replies", [
            'message' => $message,
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            throw new \RuntimeException('Failed to reply to comment: '.$response->body());
        }

        return $response->json();
    }

    public function hideComment(string $commentId, bool $hide, string $accessToken): bool
    {
        $response = $this->http()->asForm()->post("https://graph.instagram.com/{$this->graphVersion}/{$commentId}", [
            'hide' => $hide,
            'access_token' => $accessToken,
        ]);

        return $response->successful();
    }

    public function deleteComment(string $commentId, string $accessToken): bool
    {
        $response = $this->http()->delete("https://graph.instagram.com/{$this->graphVersion}/{$commentId}", [
            'access_token' => $accessToken,
        ]);

        return $response->successful();
    }

    public function setTyping(string $instagramAccountId, string $recipientId, bool $typing, string $accessToken): bool
    {
        $action = $typing ? 'typing_on' : 'typing_off';

        $response = $this->http()->post("https://graph.instagram.com/{$this->graphVersion}/{$instagramAccountId}/messages", [
            'recipient' => ['id' => $recipientId],
            'sender_action' => $action,
            'access_token' => $accessToken,
        ]);

        return $response->successful();
    }

    public function markSeen(string $instagramAccountId, string $recipientId, string $accessToken): bool
    {
        $response = $this->http()->post("https://graph.instagram.com/{$this->graphVersion}/{$instagramAccountId}/messages", [
            'recipient' => ['id' => $recipientId],
            'sender_action' => 'mark_seen',
            'access_token' => $accessToken,
        ]);

        return $response->successful();
    }
}
