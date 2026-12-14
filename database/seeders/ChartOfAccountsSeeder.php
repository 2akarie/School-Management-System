<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChartOfAccount;

class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // ─── ASSETS (1000–1999) ─────────────────────────────────────────
            ['code' => '1000', 'name' => 'Current Assets',           'type' => 'asset', 'sub_category' => 'Current Assets',     'is_system' => true],
            ['code' => '1010', 'name' => 'Cash on Hand',             'type' => 'asset', 'sub_category' => 'Cash',               'is_system' => true],
            ['code' => '1020', 'name' => 'Bank Account – Main',      'type' => 'asset', 'sub_category' => 'Bank',               'is_system' => true],
            ['code' => '1030', 'name' => 'Mobile Money (MTN / Airtel)', 'type' => 'asset', 'sub_category' => 'Mobile Money',    'is_system' => true],
            ['code' => '1040', 'name' => 'Petty Cash',               'type' => 'asset', 'sub_category' => 'Cash',               'is_system' => true],
            ['code' => '1100', 'name' => 'Accounts Receivable',      'type' => 'asset', 'sub_category' => 'Receivable',        'is_system' => true],
            ['code' => '1110', 'name' => 'Student Fees Receivable',  'type' => 'asset', 'sub_category' => 'Receivable',        'is_system' => true],
            ['code' => '1120', 'name' => 'Salary Advance Receivable','type' => 'asset', 'sub_category' => 'Receivable',        'is_system' => true],
            ['code' => '1200', 'name' => 'Prepaid Expenses',         'type' => 'asset', 'sub_category' => 'Prepaid',           'is_system' => false],
            ['code' => '1500', 'name' => 'Fixed Assets',             'type' => 'asset', 'sub_category' => 'Fixed Assets',     'is_system' => false],
            ['code' => '1510', 'name' => 'School Furniture & Equipment', 'type' => 'asset', 'sub_category' => 'Fixed Assets', 'is_system' => false],
            ['code' => '1520', 'name' => 'Computers & Technology',   'type' => 'asset', 'sub_category' => 'Fixed Assets',     'is_system' => false],

            // ─── LIABILITIES (2000–2999) ─────────────────────────────────────
            ['code' => '2000', 'name' => 'Current Liabilities',      'type' => 'liability', 'sub_category' => 'Current Liabilities', 'is_system' => true],
            ['code' => '2010', 'name' => 'Accounts Payable',         'type' => 'liability', 'sub_category' => 'Payable',        'is_system' => false],
            ['code' => '2020', 'name' => 'Salaries Payable',         'type' => 'liability', 'sub_category' => 'Payable',        'is_system' => true],
            ['code' => '2030', 'name' => 'Tax Payable',              'type' => 'liability', 'sub_category' => 'Tax',            'is_system' => false],
            ['code' => '2040', 'name' => 'Deferred Revenue',         'type' => 'liability', 'sub_category' => 'Deferred',      'is_system' => false],

            // ─── EQUITY (3000–3999) ──────────────────────────────────────────
            ['code' => '3000', 'name' => 'Owner\'s Equity',          'type' => 'equity', 'sub_category' => 'Equity',           'is_system' => true],
            ['code' => '3010', 'name' => 'Retained Earnings',        'type' => 'equity', 'sub_category' => 'Retained Earnings','is_system' => true],

            // ─── REVENUE (4000–4999) ─────────────────────────────────────────
            ['code' => '4000', 'name' => 'Revenue',                  'type' => 'revenue', 'sub_category' => 'Operating Revenue','is_system' => true],
            ['code' => '4010', 'name' => 'Tuition Fee Revenue',      'type' => 'revenue', 'sub_category' => 'Fee Revenue',     'is_system' => true],
            ['code' => '4020', 'name' => 'Registration Fee Revenue', 'type' => 'revenue', 'sub_category' => 'Fee Revenue',     'is_system' => true],
            ['code' => '4030', 'name' => 'Exam Fee Revenue',         'type' => 'revenue', 'sub_category' => 'Fee Revenue',     'is_system' => true],
            ['code' => '4040', 'name' => 'Transport Fee Revenue',    'type' => 'revenue', 'sub_category' => 'Fee Revenue',     'is_system' => true],
            ['code' => '4050', 'name' => 'Book Fee Revenue',         'type' => 'revenue', 'sub_category' => 'Fee Revenue',     'is_system' => true],
            ['code' => '4060', 'name' => 'Uniform Fee Revenue',      'type' => 'revenue', 'sub_category' => 'Fee Revenue',     'is_system' => true],
            ['code' => '4070', 'name' => 'Other Fee Revenue',        'type' => 'revenue', 'sub_category' => 'Fee Revenue',     'is_system' => false],
            ['code' => '4500', 'name' => 'Other Income',             'type' => 'revenue', 'sub_category' => 'Other Income',   'is_system' => false],

            // ─── EXPENSES (5000–5999) ─────────────────────────────────────────
            ['code' => '5000', 'name' => 'Operating Expenses',       'type' => 'expense', 'sub_category' => 'Operating',      'is_system' => true],
            ['code' => '5010', 'name' => 'Salary Expense – Teaching Staff', 'type' => 'expense', 'sub_category' => 'Payroll','is_system' => true],
            ['code' => '5020', 'name' => 'Salary Expense – Admin Staff',    'type' => 'expense', 'sub_category' => 'Payroll','is_system' => true],
            ['code' => '5030', 'name' => 'Salary Expense – Support Staff',  'type' => 'expense', 'sub_category' => 'Payroll','is_system' => false],
            ['code' => '5100', 'name' => 'Electricity & Utilities',  'type' => 'expense', 'sub_category' => 'Utilities',     'is_system' => false],
            ['code' => '5110', 'name' => 'Water',                    'type' => 'expense', 'sub_category' => 'Utilities',     'is_system' => false],
            ['code' => '5120', 'name' => 'Internet & Communication', 'type' => 'expense', 'sub_category' => 'Utilities',     'is_system' => false],
            ['code' => '5200', 'name' => 'Rent & Premises',          'type' => 'expense', 'sub_category' => 'Premises',      'is_system' => false],
            ['code' => '5210', 'name' => 'Repairs & Maintenance',    'type' => 'expense', 'sub_category' => 'Premises',      'is_system' => false],
            ['code' => '5300', 'name' => 'Office Supplies',          'type' => 'expense', 'sub_category' => 'Administrative','is_system' => false],
            ['code' => '5310', 'name' => 'Printing & Stationery',    'type' => 'expense', 'sub_category' => 'Administrative','is_system' => false],
            ['code' => '5400', 'name' => 'Transport Expense',        'type' => 'expense', 'sub_category' => 'Transport',     'is_system' => false],
            ['code' => '5500', 'name' => 'Examination Expenses',     'type' => 'expense', 'sub_category' => 'Academic',      'is_system' => false],
            ['code' => '5600', 'name' => 'Depreciation Expense',     'type' => 'expense', 'sub_category' => 'Depreciation',  'is_system' => false],
            ['code' => '5900', 'name' => 'Miscellaneous Expenses',   'type' => 'expense', 'sub_category' => 'Miscellaneous', 'is_system' => false],
        ];

        foreach ($accounts as $account) {
            ChartOfAccount::updateOrCreate(
                ['code' => $account['code']],
                array_merge($account, [
                    'current_balance' => 0.00,
                    'is_active' => true,
                ])
            );
        }

        $this->command->info('✅ Chart of Accounts seeded: ' . count($accounts) . ' accounts created.');
    }
}
