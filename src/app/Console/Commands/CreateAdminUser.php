<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\User\CreateUserAction;
use App\Enums\Roles;
use App\Models\User;
use Exception;
use Illuminate\Console\Command;

use function Laravel\Prompts\error;
use function Laravel\Prompts\info;
use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:admin-create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Creates admin user';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            $name = text(
                label: 'Enter name',
                required: true,
                validate: fn (string $value): ?string => match (true) {
                    mb_strlen($value) < 3 => 'The name must be at least 3 characters.',
                    mb_strlen($value) > 255 => 'The name must not exceed 255 characters.',
                    default => null
                }
            );

            $email = text(
                label: 'Enter email',
                required: true,
                validate: function (string $value): ?string {
                    if (! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        return 'The email must be a valid email address.';
                    }

                    if (User::query()->where('email', $value)->exists()) {
                        return 'A user with this email already exists.';
                    }

                    return null;
                }
            );

            $password = password(
                label: 'Enter password',
                required: true,
                validate: fn (string $value): ?string => match (true) {
                    mb_strlen($value) < 8 => 'The password must be at least 8 characters.',
                    default => null
                }
            );

            password(
                label: 'Confirm password',
                required: true,
                validate: function (string $value) use ($password): ?string {
                    if ($value !== $password) {
                        return 'The password confirmation does not match.';
                    }

                    return null;
                }
            );

            // Создаем пользователя
            $user = CreateUserAction::fromArray(
                [
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                ], setRole: Roles::SYSTEM_ADMIN->value
            );

            info('User created successfully!');
            info("Name: {$user->getAttribute('name')}");
            info("Email: {$user->getAttribute('email')}");

        } catch (Exception $e) {
            error('Error creating user: '.$e->getMessage());

            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
