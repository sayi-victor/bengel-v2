<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the developer account.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ["email" => "demo@healthadm.com"],
            [
                "name" => "Test User",
                "password" => "password",
            ],
        );
    }
}
