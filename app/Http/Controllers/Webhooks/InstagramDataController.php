<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\DeleteInstagramDataJob;
use App\Models\InstagramAccount;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class InstagramDataController extends Controller
{
    private function parseSignedRequest(string $signed): ?array
    {
        [$sig, $payload] = array_pad(explode('.', $signed, 2), 2, null);
        if (! $sig || ! $payload) {
            return null;
        }

        $b64 = fn (string $s) => base64_decode(strtr($s, '-_', '+/'));
        $appSecret = (string) config('instagram.app_secret');
        $expected = hash_hmac('sha256', $payload, $appSecret, true);

        return hash_equals($expected, (string) $b64($sig)) ? json_decode((string) $b64($payload), true) : null;
    }

    public function deauthorize(Request $request): Response
    {
        $data = $this->parseSignedRequest((string) $request->input('signed_request'));
        abort_unless($data && isset($data['user_id']), 400, 'Invalid signed request');

        $userId = (string) $data['user_id'];

        InstagramAccount::where('ig_user_id', $userId)
            ->orWhere('ig_scoped_id', $userId)
            ->update([
                'is_active' => false,
                'status' => 'disconnected',
                'needs_reauth' => true,
                'disconnected_at' => now(),
            ]);

        return response('DEAUTHORIZED', 200);
    }

    public function dataDeletion(Request $request): JsonResponse
    {
        $data = $this->parseSignedRequest((string) $request->input('signed_request'));
        abort_unless($data && isset($data['user_id']), 400, 'Invalid signed request');

        $code = (string) Str::uuid();
        $userId = (string) $data['user_id'];

        DeleteInstagramDataJob::dispatch($userId, $code);

        return response()->json([
            'url' => route('instagram.deletion.status', ['code' => $code]),
            'confirmation_code' => $code,
        ]);
    }

    public function status(string $code): Response
    {
        $info = Cache::get("ig:data_deletion:{$code}", [
            'status' => 'processing',
            'deleted_at' => null,
        ]);

        return response(
            '<h1>Instagram Data Deletion Status</h1>'.
            '<p>Confirmation Code: <strong>'.e($code).'</strong></p>'.
            '<p>Status: <strong>'.e($info['status']).'</strong></p>'.
            '<p>Completed At: '.e($info['deleted_at'] ?? 'Pending deletion job').'</p>',
            200
        )->header('Content-Type', 'text/html');
    }
}
