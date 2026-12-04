<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@aliafrica.com'],
            [
                'full_name'     => 'Ali Africa Admin',
                'password_hash' => Hash::make('Admin@12345'),
                'is_active'     => true,
            ]
        );
    }
}
