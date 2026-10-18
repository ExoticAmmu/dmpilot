<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin {--name= : The name of the user} {--email= : The email address of the user} {--password= : The initial password for the admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or promote a user to the platform admin role';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Ensure the admin role exists
        $adminRole = Role::findOrCreate('admin', 'web');
        Role::findOrCreate('user', 'web');

        $email = $this->option('email') ?: text(
            label: 'Admin Email address',
            required: true,
            validate: fn (string $val) => filter_var($val, FILTER_VALIDATE_EMAIL) ? null : 'Invalid email address.'
        );

        $user = User::query()->where('email', $email)->first();

        if ($user) {
            $user->assignRole($adminRole);
            $this->info("Admin user [{$user->email}] created/promoted successfully.");

            return self::SUCCESS;
        }

        $name = $this->option('name') ?: text(
            label: 'Admin Name',
            default: 'Admin User',
            required: true
        );

        $pwd = $this->option('password') ?: password(
            label: 'Password',
            required: true,
            validate: fn (string $val) => strlen($val) >= 8 ? null : 'Password must be at least 8 characters.'
        );

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($pwd),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $user->assignRole($adminRole);

        $this->info("Admin user [{$user->email}] created successfully.");

        return self::SUCCESS;
    }
}
