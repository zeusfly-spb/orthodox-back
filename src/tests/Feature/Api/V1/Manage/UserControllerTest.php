<?php

declare(strict_types=1);

use App\Enums\Roles;
use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;

use function Pest\Laravel\deleteJson;
use function Pest\Laravel\getJson;
use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

describe('UserController', function (): void {
    beforeEach(function (): void {
        $this->artisan('migrate:fresh --seed --seeder=RoleSeeder');
        $this->admin = User::factory()->create()->assignRole(Roles::SYSTEM_ADMIN);
        $this->token = auth()->login($this->admin); // Получаем JWT токен
    });

    // Index
    it('can list users with pagination', function (): void {
        User::factory()->count(15)->create();

        getJson('/api/manage/users', [
            'Authorization' => 'Bearer '.$this->token,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'email'],
                ],
                'links',
                'meta',
            ]);
    });

    // Store
    it('can create a new user', function (): void {
        $userData = User::factory()->make()->toArray();
        $userData['password'] = 'password';
        $userData['password_confirmation'] = 'password';

        postJson('/api/manage/users', $userData, [
            'Authorization' => 'Bearer '.$this->token,
        ])
            ->assertOk()
            ->assertJson(fn (AssertableJson $json): AssertableJson => $json->where('data.name', $userData['name'])
                ->where('data.email', $userData['email'])
                ->etc()
            );
    });

    // Show
    it('can show a user', function (): void {
        $user = User::factory()->create();

        getJson("/api/manage/users/{$user->id}", [
            'Authorization' => 'Bearer '.$this->token,
        ])
            ->assertOk()
            ->assertJson(fn (AssertableJson $json): AssertableJson => $json->where('data.id', $user->id)
                ->where('data.name', $user->name)
                ->etc()
            );
    });

    // Update
    it('can update a user', function (): void {
        $user = User::factory()->create();
        $newData = ['name' => 'Updated Name'];

        putJson("/api/manage/users/{$user->id}", $newData, [
            'Authorization' => 'Bearer '.$this->token,
        ])
            ->assertOk()
            ->assertJson(['data' => ['name' => 'Updated Name']]);
    });

    // Delete
    it('can soft delete a user', function (): void {
        $user = User::factory()->create();

        deleteJson("/api/manage/users/{$user->id}", [], [
            'Authorization' => 'Bearer '.$this->token,
        ])
            ->assertOk()
            ->assertJson(['data' => ['deleted_at' => true]]);
    });

    // Restore
    it('can restore a soft deleted user', function (): void {
        $user = User::factory()->create();
        $user->delete();

        patchJson("/api/manage/users/{$user->id}/restore", [], [
            'Authorization' => 'Bearer '.$this->token,
        ])
            ->assertOk()
            ->assertJson(['data' => ['deleted_at' => null]]);
    });

    // Force Delete
    it('can permanently delete a user', function (): void {
        $user = User::factory()->create();
        $user->delete();

        deleteJson("/api/manage/users/{$user->id}/force", [], [
            'Authorization' => 'Bearer '.$this->token,
        ])
            ->assertOk()
            ->assertJson(['message' => 'Deleted permanently']);
    });

    // Authorization
    it('forbids non-admin users', function (): void {
        $user = User::factory()->create(); // Обычный пользователь без роли admin
        $token = auth()->login($user);

        getJson('/api/manage/users', [
            'Authorization' => 'Bearer '.$token,
        ])
            ->assertForbidden();
    });

    it('requires authentication', function (): void {
        getJson('/api/manage/users')
            ->assertUnauthorized();
    });

    // Validation
    it('validates store request', function (): void {
        postJson('/api/manage/users', [], [
            'Authorization' => 'Bearer '.$this->token,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    });
});
