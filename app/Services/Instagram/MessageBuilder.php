<?php

declare(strict_types=1);

namespace App\Services\Instagram;

use App\Models\Automation;
use App\Models\AutomationLog;
use App\Services\ShortLinkService;
use Illuminate\Support\Str;

class MessageBuilder
{
    public function __construct(
        private ShortLinkService $links
    ) {}

    public function build(array $payload, Automation $automation, ?AutomationLog $log = null): array
    {
        $text = (string) ($payload['text'] ?? '');
        $buttons = collect($payload['buttons'] ?? [])->take(3)->map(fn ($b) => [
            'type' => 'web_url',
            'url' => $this->links->urlFor($automation, (string) ($b['url'] ?? ''), (string) ($b['title'] ?? ''), $log),
            'title' => Str::limit((string) ($b['title'] ?? ''), 20, ''),
        ])->values()->all();

        $quick = collect($payload['quick_replies'] ?? [])->take(13)->map(fn ($q) => [
            'content_type' => 'text',
            'title' => Str::limit((string) ($q['title'] ?? ''), 20, ''),
            'payload' => "AUTO:{$automation->id}:".strtoupper((string) ($q['action'] ?? 'SEND')),
        ])->values()->all();

        if ($buttons !== []) {
            $message = [
                'attachment' => [
                    'type' => 'template',
                    'payload' => [
                        'template_type' => 'button',
                        'text' => Str::limit($text, 640, ''),
                        'buttons' => $buttons,
                    ],
                ],
            ];

            if ($quick !== [] && config('instagram.templates_with_quick_replies')) {
                $message['quick_replies'] = $quick;
            }

            return $message;
        }

        $message = ['text' => Str::limit($text, 1000, '')];
        if ($quick !== []) {
            $message['quick_replies'] = $quick;
        }

        return $message;
    }
}
