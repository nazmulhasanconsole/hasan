<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@tdfx.com',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
            'is_admin' => true,
            'is_staff' => true,
            'status' => 'active',
            'kyc_status' => 'approved',
            'main_wallet' => 0,
            'profit_wallet' => 0,
            'referral_wallet' => 0,
            'referral_code' => 'ADMIN001',
        ]);

        // Create sample regular user
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'username' => 'johndoe',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
            'is_admin' => false,
            'is_staff' => false,
            'status' => 'active',
            'kyc_status' => 'pending',
            'main_wallet' => 1000.00,
            'profit_wallet' => 150.00,
            'referral_wallet' => 25.00,
            'referral_code' => 'JOHN001',
        ]);

        $this->command->info('Admin and sample users created successfully!');
        $this->command->info('Admin credentials: admin@tdfx.com / admin123');
        $this->command->info('User credentials: john@example.com / password123');
    }
}
