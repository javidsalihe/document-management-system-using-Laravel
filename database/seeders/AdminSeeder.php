<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission;
use Spatie\Permission\PermissionRegistrar;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $adminRole = Role::create(['name' => 'admin']);

        $user = User::create([
            'name' => 'javid',
            'email' => 'javidsalihe@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone_number' => '+4915754498049',
            'position' => 'angestellt',
        ]);
        $user->assignRole($adminRole);
    }
}
