<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InternalUserRoleMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_internal_roles_are_consolidated_without_changing_public_users(): void
    {
        $legacyRoles = ['admin', 'petugas', 'pimpinan'];

        foreach ($legacyRoles as $index => $role) {
            User::factory()->create([
                'email' => "legacy-{$index}@example.com",
                'role' => $role,
            ]);
        }

        $publicUser = User::factory()->create(['role' => User::ROLE_PUBLIC]);
        $migration = require base_path('database/migrations/2026_12_10_000001_consolidate_internal_user_roles.php');

        $migration->up();

        foreach ($legacyRoles as $index => $role) {
            $this->assertDatabaseHas('users', [
                'email' => "legacy-{$index}@example.com",
                'role' => User::ROLE_ADMINISTRATOR,
            ]);
        }

        $this->assertDatabaseHas('users', [
            'id' => $publicUser->id,
            'role' => User::ROLE_PUBLIC,
        ]);
    }
}
