<?php

declare(strict_types=1);

namespace App\Integrations\Instagram\Contracts;

/**
 * Interface contract for Meta Instagram Graph API calls.
 *
 * Official Meta Docs Reference:
 * https://developers.facebook.com/docs/instagram-platform/instagram-api-with-instagram-login/business-login-for-instagram
 * https://developers.facebook.com/docs/messenger-platform/instagram/features/webhook
 */
interface InstagramClientInterface
{
    /**
     * Exchange OAuth authorization code for a short-lived user token.
     *
     * @return array{access_token: string, user_id: string}
     */
    public function exchangeCodeForToken(string $code, string $redirectUri): array;

    /**
     * Exchange short-lived token for a 60-day long-lived access token.
     *
     * @return array{access_token: string, token_type: string, expires_in: int}
     */
    public function exchangeForLongLivedToken(string $shortLivedToken): array;

    /**
     * Refresh a long-lived access token (must be >= 24h old and unexpired).
     *
     * @return array{access_token: string, token_type: string, expires_in: int}
     */
    public function refreshLongLivedToken(string $accessToken): array;

    /**
     * Fetch user profile details.
     *
     * @return array{id: string, username: string, name?: string, account_type?: string, profile_picture_url?: string, followers_count?: int}
     */
    public function getUserProfile(string $accessToken): array;

    /**
     * Subscribe Instagram account to webhooks via subscribed_apps endpoint.
     *
     * @param  array<string>  $fields
     */
    public function subscribeWebhooks(string $instagramAccountId, string $accessToken, array $fields = []): bool;

    /**
     * Send a text message to an Instagram scoped user ID.
     *
     * @return array{recipient_id: string, message_id: string}
     */
    public function sendText(string $instagramAccountId, string $recipientId, string $text, string $accessToken): array;

    /**
     * Send a private reply DM to a user's comment.
     *
     * @return array{recipient_id: string, message_id: string}
     */
    public function sendPrivateReply(string $instagramAccountId, string $commentId, string $text, string $accessToken): array;

    /**
     * Reply publicly to an Instagram comment.
     *
     * @return array{id: string}
     */
    public function replyToComment(string $commentId, string $message, string $accessToken): array;

    /**
     * Hide or unhide a comment.
     */
    public function hideComment(string $commentId, bool $hide, string $accessToken): bool;

    /**
     * Delete an Instagram comment.
     */
    public function deleteComment(string $commentId, string $accessToken): bool;

    /**
     * Send typing indicator on/off.
     */
    public function setTyping(string $instagramAccountId, string $recipientId, bool $typing, string $accessToken): bool;

    /**
     * Mark message as seen.
     */
    public function markSeen(string $instagramAccountId, string $recipientId, string $accessToken): bool;
}
