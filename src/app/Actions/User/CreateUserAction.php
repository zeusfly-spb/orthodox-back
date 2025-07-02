<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Enums\Roles;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;

final readonly class CreateUserAction
{
    private function __construct(
        private string $name,
        private string $email,
        private string $password,
        private string $full_name,
        private ?string $phone,
        private ?string $company_name,
        private ?string $company_inn,
        private ?string $role,
    ) {}

    /**
     * @param  array<string, mixed>  $inputArr
     */
    public static function fromArray(array $inputArr, string $setRole = Roles::USER->value): User
    {
        $self = new self(
            name: data_get($inputArr, 'name') ?? data_get($inputArr, 'full_name'),
            email: data_get($inputArr, 'email'),
            password: data_get($inputArr, 'password'),
            full_name: data_get($inputArr, 'full_name') ?? data_get($inputArr, 'name'),
            phone: data_get($inputArr, 'phone'),
            company_name: data_get($inputArr, 'company_name'),
            company_inn: data_get($inputArr, 'company_inn'),
            role: $setRole,
        );

        return self::handle($self);
    }

    private static function handle(self $instance): User
    {
        $data = self::filterData($instance);

        $user = User::query()->create([
            'email' => $instance->email,
            'password' => Hash::make($instance->password),
            ...$data,
        ]);

        if ($instance->role !== null && $instance->role !== '' && $instance->role !== '0') {
            $user->assignRole($instance->role);
        }

        event(new Registered($user));

        return $user->fresh();
    }

    /**
     * @return string[]
     */
    private static function filterData(self $instance): array
    {
        $arr = [
            'name' => $instance->name,
            'full_name' => $instance->full_name,
            'phone' => $instance->phone,
            'company_name' => $instance->company_name,
            'company_inn' => $instance->company_inn,
        ];

        return array_filter($arr, static fn ($value): bool => $value !== null);
    }
}
