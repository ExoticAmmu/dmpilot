<?php

use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\App\WorkspaceController;
use App\Http\Controllers\Auth\SocialAuthController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::inertia('/pricing', 'Pricing')->name('pricing');
Route::inertia('/features', 'Features')->name('features');
Route::inertia('/styleguide', 'Styleguide')->name('styleguide');
Route::inertia('/onboarding', 'Onboarding')->name('onboarding');

// Social Authentication Routes
Route::prefix('auth')->name('auth.social.')->group(function () {
    Route::get('/social/complete-email', [SocialAuthController::class, 'showCompleteEmail'])->name('complete-email');
    Route::post('/social/complete-email', [SocialAuthController::class, 'storeCompleteEmail'])->name('complete-email.store');

    Route::get('/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('redirect');
    Route::get('/{provider}/callback', [SocialAuthController::class, 'callback'])->middleware('throttle:30,1')->name('callback');
});

use App\Http\Controllers\App\InstagramAccountController;
use App\Http\Controllers\App\InstagramSimulatorController;
use App\Http\Controllers\Webhooks\MetaWebhookController;
use Illuminate\Http\Request;

// Public Meta Webhook Endpoints (Section 6.4)
Route::prefix('webhooks')->group(function () {
    Route::get('/meta', [MetaWebhookController::class, 'verify'])->name('webhooks.meta.verify');
    Route::post('/meta', [MetaWebhookController::class, 'receive'])->middleware('throttle:600,1')->name('webhooks.meta.receive');
});

Route::middleware(['auth', 'verified', 'workspace'])->group(function () {
    Route::get('dashboard', function (Request $request) {
        if ($request->user()->hasRole('admin') && ! $request->has('creator_view')) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('app.dashboard');
    })->name('dashboard');
});

Route::redirect('/app', '/app/dashboard');

Route::middleware(['auth', 'verified', 'workspace'])
    ->prefix('app')
    ->name('app.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::post('/workspaces/{workspace}/switch', [WorkspaceController::class, 'switch'])->name('workspaces.switch');
        Route::delete('/social/{provider}', [SocialAuthController::class, 'unlink'])->name('social.unlink');

        // Instagram Management Routes
        Route::get('/instagram', [InstagramAccountController::class, 'index'])->name('instagram.index');
        Route::get('/instagram/connect', [InstagramAccountController::class, 'connect'])->name('instagram.connect');
        Route::get('/instagram/callback', [InstagramAccountController::class, 'callback'])->name('instagram.callback');
        Route::delete('/instagram/{account}', [InstagramAccountController::class, 'disconnect'])->name('instagram.disconnect');
        Route::get('/instagram/{account}/health', [InstagramAccountController::class, 'health'])->name('instagram.health');

        // Webhook Simulator Route
        Route::post('/instagram/simulate', [InstagramSimulatorController::class, 'simulate'])->name('instagram.simulate');

        // ReplyFlow Automation App Routes
        Route::inertia('/inbox', 'App/Inbox/Index')->name('inbox');
        Route::inertia('/flows', 'App/Flows/Index')->name('flows.index');
        Route::get('/flows/{id}/builder', function () {
            return inertia('App/Flows/Builder');
        })->name('flows.builder');
        Route::inertia('/contacts', 'App/Contacts/Index')->name('contacts.index');
        Route::inertia('/broadcasts', 'App/Broadcasts/Index')->name('broadcasts.index');
        Route::inertia('/growth', 'App/Growth/Index')->name('growth.index');
        Route::inertia('/analytics', 'App/Analytics/Index')->name('analytics.index');
        Route::inertia('/team', 'App/Team/Index')->name('team.index');
        Route::inertia('/billing', 'App/Billing/Index')->name('billing.index');
    });

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', App\Http\Controllers\Admin\DashboardController::class)->name('dashboard');
        Route::inertia('/users', 'Admin/Users/Index')->name('users');
        Route::inertia('/workspaces', 'Admin/Users/Index')->name('workspaces');
        Route::inertia('/instagram-accounts', 'Admin/Users/Index')->name('instagram');
        Route::inertia('/plans', 'Admin/Users/Index')->name('plans');
        Route::inertia('/subscriptions', 'Admin/Users/Index')->name('subscriptions');
        Route::inertia('/webhooks', 'Admin/Webhooks/Index')->name('webhooks');
        Route::inertia('/audit', 'Admin/Webhooks/Index')->name('audit');
        Route::inertia('/settings', 'Admin/Dashboard/Index')->name('settings');
    });

require __DIR__.'/settings.php';
