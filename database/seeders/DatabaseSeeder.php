<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! \App\Models\User::query()->where('role', 'admin')->exists()) {
            $this->call(AdminUserSeeder::class);
        }
    }
}
