<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dsap.test'],
            [
                'name' => 'Administrator DSAP',
                'password' => 'password',
                'role' => 'admin',
            ]
        );
    }
}
