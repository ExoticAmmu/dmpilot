<?php

declare(strict_types=1);

use App\Http\Controllers\Webhooks\InstagramDataController;
use App\Http\Controllers\Webhooks\InstagramWebhookController;
use App\Http\Middleware\VerifyMetaSignature;
use Illuminate\Support\Facades\Route;

Route::get('/webhooks/instagram', [InstagramWebhookController::class, 'verify']);
Route::post('/webhooks/instagram', [InstagramWebhookController::class, 'handle'])
    ->middleware(VerifyMetaSignature::class);

Route::post('/webhooks/instagram/deauthorize', [InstagramDataController::class, 'deauthorize']);
Route::post('/webhooks/instagram/data-deletion', [InstagramDataController::class, 'dataDeletion']);
