<?php

namespace Database\Factories;

use App\Models\InstagramAccount;
use App\Models\InstagramContact;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstagramContact>
 */
class InstagramContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'instagram_account_id' => InstagramAccount::factory(),
            'igsid' => fake()->unique()->numerify('178414000#########'),
            'username' => fake()->userName(),
            'name' => fake()->name(),
            'subscription_status' => 'subscribed',
            'opt_in_source' => 'comment',
            'is_blocked' => false,
        ];
    }
}
