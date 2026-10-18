<?php

namespace Database\Factories;

use App\Models\InstagramAccount;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstagramAccount>
 */
class InstagramAccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'workspace_id' => Workspace::factory(),
            'facebook_page_id' => fake()->numerify('##########'),
            'instagram_business_id' => fake()->unique()->numerify('178414000#########'),
            'ig_user_id' => fake()->numerify('178414000#########'),
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'access_token' => 'EAAG_test_token_'.fake()->sha256(),
            'account_type' => 'BUSINESS',
            'status' => 'connected',
            'is_active' => true,
        ];
    }
}
