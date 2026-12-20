<?php

namespace App\Console\Commands;

use App\Models\AdminUser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminCommand extends Command
{
    protected $signature = 'luna:create-admin
                            {--username= : Admin username (min 3, max 100 chars)}
                            {--email= : Unique admin email address}';

    protected $description = 'Securely create an administrator account (reads LUNA_ADMIN_PASSWORD or prompts interactively)';

    public function handle(): int
    {
        $username = $this->option('username') ?? $this->ask('Admin username');
        $email = $this->option('email') ?? $this->ask('Admin email address');

        $envPassword = $_SERVER['LUNA_ADMIN_PASSWORD'] ?? $_ENV['LUNA_ADMIN_PASSWORD'] ?? getenv('LUNA_ADMIN_PASSWORD');
        $password = is_string($envPassword) ? $envPassword : '';
        if ($password === '') {
            if (! $this->input->isInteractive()) {
                $this->error('Password required: set LUNA_ADMIN_PASSWORD or run interactively.');

                return self::FAILURE;
            }

            $password = $this->secret('Admin password (min 10 characters)');
            $confirmation = $this->secret('Confirm admin password');

            if ($password !== $confirmation) {
                $this->error('Passwords do not match.');

                return self::FAILURE;
            }
        }

        $validator = Validator::make([
            'username' => is_string($username) ? trim($username) : '',
            'email' => is_string($email) ? strtolower(trim($email)) : '',
            'password' => $password,
        ], [
            'username' => ['required', 'string', 'min:3', 'max:100', 'alpha_dash', 'unique:admin_users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admin_users,email'],
            'password' => ['required', 'string', Password::min(10)->letters()->numbers()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $validated = $validator->validated();

        $admin = AdminUser::query()->create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $this->info(sprintf('Administrator account "%s" created successfully (ID: %d).', $admin->username, $admin->id));

        return self::SUCCESS;
    }
}
