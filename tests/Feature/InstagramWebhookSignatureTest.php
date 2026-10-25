<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;

test('meta webhook hub challenge verification succeeds with valid token', function () {
    Config::set('instagram.webhook_verify_token', 'test_verify_token_123');

    $response = $this->get('/api/webhooks/instagram?hub_mode=subscribe&hub_verify_token=test_verify_token_123&hub_challenge=99887766');

    $response->assertOk()
        ->assertSee('99887766');
});

test('meta webhook hub challenge verification rejects invalid token with 403', function () {
    Config::set('instagram.webhook_verify_token', 'test_verify_token_123');

    $response = $this->get('/api/webhooks/instagram?hub_mode=subscribe&hub_verify_token=wrong_token&hub_challenge=99887766');

    $response->assertForbidden();
});

test('meta webhook rejects request with missing X-Hub-Signature-256 header with 401', function () {
    $response = $this->postJson('/api/webhooks/instagram', [
        'object' => 'instagram',
        'entry' => [],
    ]);

    $response->assertStatus(401);
});

test('meta webhook rejects request with invalid HMAC signature with 401', function () {
    Config::set('instagram.app_secret', 'test_meta_app_secret_123');

    $payload = json_encode(['object' => 'instagram', 'entry' => []]);

    $response = $this->call(
        'POST',
        '/api/webhooks/instagram',
        [],
        [],
        [],
        [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => 'sha256=invalid_tampered_signature',
        ],
        $payload
    );

    $response->assertStatus(401);
});

test('meta webhook accepts request with valid HMAC signature and returns 200', function () {
    Config::set('instagram.app_secret', 'test_meta_app_secret_123');

    $payload = json_encode([
        'object' => 'instagram',
        'entry' => [
            [
                'id' => '17841400000000001',
                'changes' => [
                    [
                        'field' => 'comments',
                        'value' => [
                            'id' => 'comment_999',
                            'text' => 'LINK',
                            'from' => ['id' => 'user_888', 'username' => 'testuser'],
                        ],
                    ],
                ],
            ],
        ],
    ]);

    $signature = 'sha256='.hash_hmac('sha256', (string) $payload, 'test_meta_app_secret_123');

    $response = $this->call(
        'POST',
        '/api/webhooks/instagram',
        [],
        [],
        [],
        [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => $signature,
        ],
        $payload
    );

    $response->assertOk()
        ->assertSee('EVENT_RECEIVED');
});
