<?php

declare(strict_types=1);

namespace App\Http\Requests\App;

use App\Models\InstagramAccount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimulateWebhookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $workspace = $this->user()?->currentWorkspace();

        if (! $workspace) {
            return false;
        }

        return InstagramAccount::query()
            ->where('workspace_id', $workspace->id)
            ->where('id', $this->input('instagram_account_id'))
            ->exists();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'instagram_account_id' => ['required', 'integer', 'exists:instagram_accounts,id'],
            'type' => ['required', Rule::in(['message', 'comment'])],
            'sender_id' => ['nullable', 'string', 'max:255'],
            'sender_username' => ['nullable', 'string', 'max:255'],
            'text' => ['required', 'string', 'max:1000'],
        ];
    }
}
