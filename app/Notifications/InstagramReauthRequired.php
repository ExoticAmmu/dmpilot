<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\InstagramAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InstagramReauthRequired extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public InstagramAccount $account
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->error()
            ->subject("Action Required: Reconnect Instagram account @{$this->account->username}")
            ->line("The Instagram access token for @{$this->account->username} has expired or was revoked.")
            ->line('Reason: '.($this->account->last_error ?: 'Authentication expired'))
            ->line('Automations are currently paused for this account until you reconnect.')
            ->action('Reconnect Instagram Account', url('/app/instagram'))
            ->line('Thank you for using '.config('app.name').'!');
    }
}
