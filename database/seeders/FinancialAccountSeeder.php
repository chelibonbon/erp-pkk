<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FinancialAccount;

class FinancialAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Cash on Hand',
                'account_number' => 'CASH001',
                'type' => 'cash',
                'account_holder' => 'Company',
                'balance' => 50000000,
                'is_active' => true,
                'description' => 'Physical cash in office',
            ],
            [
                'name' => 'BCA Account',
                'account_number' => '1234567890',
                'type' => 'bank',
                'bank_name' => 'Bank Central Asia',
                'account_holder' => 'PT Usaha Maju',
                'balance' => 250000000,
                'is_active' => true,
                'description' => 'Main company bank account',
            ],
            [
                'name' => 'Mandiri Account',
                'account_number' => '0987654321',
                'type' => 'bank',
                'bank_name' => 'Bank Mandiri',
                'account_holder' => 'PT Usaha Maju',
                'balance' => 100000000,
                'is_active' => true,
                'description' => 'Secondary bank account',
            ],
            [
                'name' => 'GoPay Business',
                'account_number' => 'GOPAY001',
                'type' => 'digital_wallet',
                'account_holder' => 'PT Usaha Maju',
                'balance' => 25000000,
                'is_active' => true,
                'description' => 'Digital payment account',
            ],
        ];

        foreach ($accounts as $account) {
            FinancialAccount::create($account);
        }
    }
}
