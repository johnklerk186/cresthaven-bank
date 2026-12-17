<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the fund administrator account.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@cresthaven.bank'],
            [
                'name' => 'Admin',
                'password' => Hash::make('KFB-3ba63546fdb2!aZ9'),
                'email_verified_at' => now(),
            ],
        );
    }
}
