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
        User::query()->firstOrCreate(
            ['email' => 'alex@taskmanager.app'],
            [
                'name' => 'Alex Kim',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );

        $this->call([
            TaskSeeder::class,
        ]);
    }
}
