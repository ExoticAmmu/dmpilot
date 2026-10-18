<?php

declare(strict_types=1);

namespace App\Integrations\Instagram;

use App\Integrations\Instagram\Contracts\InstagramClientInterface;

class FakeInstagramClient implements InstagramClientInterface
{
    /** @var array<string, mixed> */
    public array $userProfileResponse = [
        'id' => '17841400000000099',
        'username' => 'test_creator_brand',
        'name' => 'Test Creator Brand',
        'account_type' => 'BUSINESS',
        'profile_picture_url' => 'https://example.com/avatar.jpg',
        'followers_count' => 12500,
    ];

    /** @var array<int, array{instagram_account_id: string, recipient_id: string, text: string}> */
    public array $sentMessages = [];

    /** @var array<int, array{instagram_account_id: string, comment_id: string, text: string}> */
    public array $sentPrivateReplies = [];

    /** @var array<int, array{comment_id: string, message: string}> */
    public array $sentCommentReplies = [];

    /** @var array<int, string> */
    public array $subscribedAccounts = [];

    public function exchangeCodeForToken(string $code, string $redirectUri): array
    {
        return [
            'access_token' => 'fake_short_lived_token_'.bin2hex(random_bytes(8)),
            'user_id' => $this->userProfileResponse['id'],
        ];
    }

    public function exchangeForLongLivedToken(string $shortLivedToken): array
    {
        return [
            'access_token' => 'fake_long_lived_token_'.bin2hex(random_bytes(16)),
            'token_type' => 'bearer',
            'expires_in' => 5184000, // 60 days in seconds
        ];
    }

    public function refreshLongLivedToken(string $accessToken): array
    {
        return [
            'access_token' => 'fake_refreshed_long_lived_token_'.bin2hex(random_bytes(16)),
            'token_type' => 'bearer',
            'expires_in' => 5184000,
        ];
    }

    public function getUserProfile(string $accessToken): array
    {
        return $this->userProfileResponse;
    }

    public function subscribeWebhooks(string $instagramAccountId, string $accessToken, array $fields = []): bool
    {
        $this->subscribedAccounts[] = $instagramAccountId;

        return true;
    }

    public function sendText(string $instagramAccountId, string $recipientId, string $text, string $accessToken): array
    {
        $messageId = 'mid_fake_'.bin2hex(random_bytes(8));

        $this->sentMessages[] = [
            'instagram_account_id' => $instagramAccountId,
            'recipient_id' => $recipientId,
            'text' => $text,
        ];

        return [
            'recipient_id' => $recipientId,
            'message_id' => $messageId,
        ];
    }

    public function sendPrivateReply(string $instagramAccountId, string $commentId, string $text, string $accessToken): array
    {
        $messageId = 'mid_fake_priv_'.bin2hex(random_bytes(8));

        $this->sentPrivateReplies[] = [
            'instagram_account_id' => $instagramAccountId,
            'comment_id' => $commentId,
            'text' => $text,
        ];

        return [
            'recipient_id' => 'fake_commenter_id',
            'message_id' => $messageId,
        ];
    }

    public function replyToComment(string $commentId, string $message, string $accessToken): array
    {
        $this->sentCommentReplies[] = [
            'comment_id' => $commentId,
            'message' => $message,
        ];

        return [
            'id' => 'reply_id_fake_'.bin2hex(random_bytes(6)),
        ];
    }

    public function hideComment(string $commentId, bool $hide, string $accessToken): bool
    {
        return true;
    }

    public function deleteComment(string $commentId, string $accessToken): bool
    {
        return true;
    }

    public function setTyping(string $instagramAccountId, string $recipientId, bool $typing, string $accessToken): bool
    {
        return true;
    }

    public function markSeen(string $instagramAccountId, string $recipientId, string $accessToken): bool
    {
        return true;
    }
}
