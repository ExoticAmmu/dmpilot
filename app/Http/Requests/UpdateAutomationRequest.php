<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\MatchType;
use App\Enums\MediaScope;
use App\Enums\TriggerType;
use App\Support\KeywordMatcher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateAutomationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'priority' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'trigger_type' => ['sometimes', 'required', Rule::enum(TriggerType::class)],
            'media_scope' => ['sometimes', 'required', Rule::enum(MediaScope::class)],
            'target_media_id' => ['nullable', 'string', 'max:100'],
            'target_media_permalink' => ['nullable', 'string', 'max:500'],
            'match_type' => ['sometimes', 'required', Rule::enum(MatchType::class)],
            'whole_word' => ['boolean'],
            'keywords' => ['nullable', 'array', 'max:50'],
            'keywords.*' => ['string', 'max:100'],
            'include_replies' => ['boolean'],
            'allow_repeat' => ['boolean'],
            'repeat_cooldown_hours' => ['nullable', 'integer', 'min:1', 'max:720'],
            'reply_to_comment' => ['boolean'],
            'comment_reply_variations' => ['nullable', 'array', 'max:10'],
            'comment_reply_variations.*' => ['string', 'max:300'],
            'require_follow' => ['boolean'],
            'collect_email' => ['boolean'],
            'follow_gate_payload' => ['nullable', 'array'],
            'follow_retry_payload' => ['nullable', 'array'],
            'email_prompt_payload' => ['nullable', 'array'],
            'dm_payload' => ['sometimes', 'required', 'array'],
            'dm_payload.text' => ['required_with:dm_payload', 'string', 'max:1000'],
            'dm_payload.buttons' => ['nullable', 'array', 'max:3'],
            'dm_payload.buttons.*.title' => ['required_with:dm_payload.buttons', 'string', 'max:20'],
            'dm_payload.buttons.*.url' => ['required_with:dm_payload.buttons', 'url', 'regex:/^https:\/\//i'],
            'dm_payload.quick_replies' => ['nullable', 'array', 'max:13'],
            'dm_payload.quick_replies.*.title' => ['required_with:dm_payload.quick_replies', 'string', 'max:20'],
            'dm_payload.quick_replies.*.action' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $dm = $this->input('dm_payload', []);
            if (! empty($dm)) {
                $buttons = $dm['buttons'] ?? [];
                $quick = $dm['quick_replies'] ?? [];
                $text = (string) ($dm['text'] ?? '');

                if (! empty($buttons) && ! empty($quick) && ! config('instagram.templates_with_quick_replies')) {
                    $validator->errors()->add('dm_payload', 'Buttons and quick replies cannot both be set on the same message step.');
                }

                if (! empty($buttons) && mb_strlen($text) > 640) {
                    $validator->errors()->add('dm_payload.text', 'Text cannot exceed 640 characters when template buttons are present.');
                }
            }

            if ($this->has('keywords')) {
                $matchType = $this->input('match_type');
                $keywords = $this->input('keywords', []);

                if ($matchType && $matchType !== MatchType::Any->value && empty($keywords)) {
                    $validator->errors()->add('keywords', 'At least one keyword is required unless match type is set to Any.');
                }

                foreach ($keywords as $kw) {
                    if (KeywordMatcher::normalize((string) $kw) === '') {
                        $validator->errors()->add('keywords', "Keyword '{$kw}' contains no alphanumeric characters after normalization.");
                    }
                }
            }
        });
    }
}
