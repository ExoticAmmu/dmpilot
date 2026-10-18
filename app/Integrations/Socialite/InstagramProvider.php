<?php

declare(strict_types=1);

namespace App\Integrations\Socialite;

use GuzzleHttp\RequestOptions;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\ProviderInterface;
use Laravel\Socialite\Two\User;

/**
 * Custom Socialite Provider for Instagram Login (Identity & Authentication).
 *
 * Official Meta Documentation Reference:
 * https://developers.facebook.com/docs/instagram-platform/instagram-api-with-instagram-login/business-login-for-instagram
 */
class InstagramProvider extends AbstractProvider implements ProviderInterface
{
    /**
     * The default scopes being requested for user authentication.
     * Note: Minimal identity scope according to Section 5.4.
     *
     * @var array<int, string>
     */
    protected $scopes = [
        'instagram_business_basic',
    ];

    /**
     * The separating character for the requested scopes.
     *
     * @var string
     */
    protected $scopeSeparator = ',';

    /**
     * Get the authentication URL for the provider.
     */
    protected function getAuthUrl($state): string
    {
        return $this->buildAuthUrlFromBase('https://www.instagram.com/oauth/authorize', $state);
    }

    /**
     * Get the token URL for the provider.
     */
    protected function getTokenUrl(): string
    {
        return 'https://api.instagram.com/oauth/access_token';
    }

    /**
     * Get the raw user for the given access token.
     *
     * @param  string  $token
     * @return array<string, mixed>
     */
    protected function getUserByToken($token): array
    {
        $response = $this->getHttpClient()->get('https://graph.instagram.com/me', [
            RequestOptions::HEADERS => [
                'Accept' => 'application/json',
            ],
            RequestOptions::QUERY => [
                'fields' => 'id,username,account_type,profile_picture_url',
                'access_token' => $token,
            ],
        ]);

        return (array) json_decode((string) $response->getBody(), true);
    }

    /**
     * Map the raw user array to a Socialite User instance.
     *
     * @param  array<string, mixed>  $user
     */
    protected function mapUserToObject(array $user): User
    {
        return (new User)->setRaw($user)->map([
            'id' => $user['id'] ?? null,
            'nickname' => $user['username'] ?? null,
            'name' => $user['username'] ?? 'Instagram User',
            'email' => null, // Instagram Login does NOT return email (Section 5.2)
            'avatar' => $user['profile_picture_url'] ?? null,
        ]);
    }

    /**
     * Get the POST fields for the token request.
     *
     * @param  string  $code
     * @return array<string, string>
     */
    protected function getTokenFields($code): array
    {
        return [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $this->redirectUrl,
        ];
    }
}
