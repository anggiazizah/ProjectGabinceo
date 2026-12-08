<?php

namespace Tests\Concerns;

use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;

trait BuatUser
{
    protected function buatUser(string $namaRole): User
    {
        $role = Role::firstOrCreate(['nama' => $namaRole]);
        $user = User::factory()->create();

        UserRole::create(['user_id' => $user->id, 'role_id' => $role->id]);

        return $user;
    }
}
