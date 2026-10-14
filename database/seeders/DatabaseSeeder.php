<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(YayasanSeeder::class);

        $admin = new User([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@edunexa.test',
            'password' => 'GantiSaya123!',
        ]);
        $admin->role = User::ROLE_SUPER_ADMIN;
        $admin->save();
    }
}