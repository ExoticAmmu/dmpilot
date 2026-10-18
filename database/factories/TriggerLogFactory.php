<?php

namespace Database\Factories;

use App\Models\Automation;
use App\Models\InstagramAccount;
use App\Models\TriggerLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TriggerLog>
 */
class TriggerLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'automation_id' => Automation::factory(),
            'instagram_account_id' => InstagramAccount::factory(),
            'recipient_igsid' => fake()->numerify('178414000#########'),
            'trigger_source' => 'reel_comment',
            'status' => TriggerLog::STATUS_COMPLETED,
        ];
    }
}
