<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Schema;
use App\Models\PaymentGateway;
use App\Models\UserRanking;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample investment schemas
        Schema::create([
            'name' => 'Starter Plan',
            'description' => 'Perfect for beginners. Start your investment journey with this low-risk plan.',
            'min_amount' => 100.00,
            'max_amount' => 1000.00,
            'return_type' => 'percentage',
            'return_amount' => 2.5,
            'return_interval' => 'daily',
            'total_return_percentage' => 150,
            'capital_back' => true,
            'status' => 'active',
            'featured' => true,
            'duration_hours' => 1440, // 60 days
        ]);

        Schema::create([
            'name' => 'Premium Plan',
            'description' => 'High returns with moderate risk. Ideal for experienced investors.',
            'min_amount' => 1000.00,
            'max_amount' => 10000.00,
            'return_type' => 'percentage',
            'return_amount' => 3.5,
            'return_interval' => 'daily',
            'total_return_percentage' => 200,
            'capital_back' => true,
            'status' => 'active',
            'featured' => true,
            'duration_hours' => 1440, // 60 days
        ]);

        Schema::create([
            'name' => 'VIP Plan',
            'description' => 'Maximum returns for high-value investments. Premium investment opportunity.',
            'min_amount' => 10000.00,
            'max_amount' => 100000.00,
            'return_type' => 'percentage',
            'return_amount' => 5.0,
            'return_interval' => 'daily',
            'total_return_percentage' => 300,
            'capital_back' => true,
            'status' => 'active',
            'featured' => true,
            'duration_hours' => 1440, // 60 days
        ]);

        // Create sample payment gateways
        PaymentGateway::create([
            'name' => 'PayPal',
            'code' => 'paypal',
            'type' => 'both',
            'supported_currencies' => json_encode(['USD', 'EUR', 'GBP']),
            'min_amount' => 10.00,
            'max_amount' => 10000.00,
            'fee_percentage' => 2.9,
            'fee_fixed' => 0.30,
            'status' => 'active',
            'description' => 'PayPal payment gateway for deposits and withdrawals',
        ]);

        PaymentGateway::create([
            'name' => 'Stripe',
            'code' => 'stripe',
            'type' => 'both',
            'supported_currencies' => json_encode(['USD', 'EUR', 'GBP', 'CAD', 'AUD']),
            'min_amount' => 10.00,
            'max_amount' => 50000.00,
            'fee_percentage' => 2.9,
            'fee_fixed' => 0.30,
            'status' => 'active',
            'description' => 'Stripe payment gateway for deposits and withdrawals',
        ]);

        PaymentGateway::create([
            'name' => 'Bitcoin',
            'code' => 'bitcoin',
            'type' => 'both',
            'supported_currencies' => json_encode(['BTC']),
            'min_amount' => 0.001,
            'max_amount' => 10.00,
            'fee_percentage' => 1.0,
            'fee_fixed' => 0.0001,
            'status' => 'active',
            'description' => 'Bitcoin cryptocurrency payments',
        ]);

        // Create sample user rankings
        UserRanking::create([
            'name' => 'Bronze',
            'badge' => '🥉',
            'level' => 1,
            'min_profit_required' => 100.00,
            'bonus_amount' => 10.00,
            'bonus_type' => 'fixed',
            'description' => 'Bronze level achieved with $100 profit',
            'status' => 'active',
        ]);

        UserRanking::create([
            'name' => 'Silver',
            'badge' => '🥈',
            'level' => 2,
            'min_profit_required' => 500.00,
            'bonus_amount' => 50.00,
            'bonus_type' => 'fixed',
            'description' => 'Silver level achieved with $500 profit',
            'status' => 'active',
        ]);

        UserRanking::create([
            'name' => 'Gold',
            'badge' => '🥇',
            'level' => 3,
            'min_profit_required' => 1000.00,
            'bonus_amount' => 100.00,
            'bonus_type' => 'fixed',
            'description' => 'Gold level achieved with $1000 profit',
            'status' => 'active',
        ]);

        UserRanking::create([
            'name' => 'Platinum',
            'badge' => '💎',
            'level' => 4,
            'min_profit_required' => 5000.00,
            'bonus_amount' => 500.00,
            'bonus_type' => 'fixed',
            'description' => 'Platinum level achieved with $5000 profit',
            'status' => 'active',
        ]);

        // Create sample referral targets using DB facade
        DB::table('referral_targets')->insert([
            [
                'name' => 'Deposit Bonus',
                'type' => 'deposit',
                'target_amount' => 100.00,
                'bonus_percentage' => 5.0,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Investment Bonus',
                'type' => 'investment',
                'target_amount' => 500.00,
                'bonus_percentage' => 3.0,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create sample site settings
        $settings = [
            'site_name' => 'TDFX - Advanced Investment System',
            'site_title' => 'TDFX - Advanced Investment System',
            'site_email' => 'admin@tdfx.com',
            'site_phone' => '+1 (555) 123-4567',
            'site_address' => '123 Investment Street, Finance City, FC 12345',
            'site_currency' => 'USD',
            'site_timezone' => 'UTC',
            'maintenance_mode' => '0',
            'signup_bonus' => '10.00',
            'referral_bonus' => '5.0',
            'kyc_required' => '1',
            'min_withdrawal' => '50.00',
            'max_withdrawal' => '10000.00',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::create([
                'key' => $key,
                'value' => $value,
                'group' => 'general',
                'description' => ucwords(str_replace('_', ' ', $key)),
            ]);
        }

        $this->command->info('Sample data created successfully!');
    }
}
