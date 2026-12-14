<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolSetting;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\StudentCategory;
use App\Models\PaymentMethod;
use App\Models\FeeType;
use App\Models\ChartOfAccount;

class SchoolSettingsSeeder extends Seeder
{
    public function run(): void
    {
        // School Settings
        SchoolSetting::updateOrCreate(['id' => 1], [
            'school_name'     => 'Grand Horizon Academy',
            'school_code'     => 'GHA-2026',
            'address'         => '123 Education Boulevard, Knowledge City',
            'phone'           => '+1 (555) 000-0001',
            'email'           => 'admin@grandhorizon.edu',
            'currency_code'   => 'USD',
            'currency_symbol' => '$',
            'decimal_precision' => 2,
        ]);
        $this->command->info('✅ School Settings seeded.');

        // Academic Year
        $academicYear = AcademicYear::updateOrCreate(['name' => '2025/2026'], [
            'start_date' => '2025-09-01',
            'end_date'   => '2026-07-31',
            'is_current' => true,
        ]);

        // Terms
        $terms = [
            ['name' => 'Term 1', 'start_date' => '2025-09-01', 'end_date' => '2025-12-15', 'is_current' => false],
            ['name' => 'Term 2', 'start_date' => '2026-01-13', 'end_date' => '2026-04-10', 'is_current' => true],
            ['name' => 'Term 3', 'start_date' => '2026-05-04', 'end_date' => '2026-07-31', 'is_current' => false],
        ];
        foreach ($terms as $term) {
            Term::updateOrCreate(
                ['academic_year_id' => $academicYear->id, 'name' => $term['name']],
                $term
            );
        }

        // Update school settings with current academic year and term
        $currentTerm = Term::where('academic_year_id', $academicYear->id)->where('is_current', true)->first();
        SchoolSetting::where('id', 1)->update([
            'current_academic_year_id' => $academicYear->id,
            'current_term_id' => $currentTerm?->id,
        ]);
        $this->command->info('✅ Academic Year & Terms seeded.');

        // Student Categories
        $categories = [
            ['name' => 'Full Fee',       'discount_percentage' => 0.00,  'fixed_discount_amount' => 0.00, 'description' => '100% fee – no discount'],
            ['name' => 'Half Fee',       'discount_percentage' => 50.00, 'fixed_discount_amount' => 0.00, 'description' => '50% discount on all fees'],
            ['name' => 'Free / Scholarship', 'discount_percentage' => 100.00, 'fixed_discount_amount' => 0.00, 'description' => 'Full scholarship – 100% discount'],
            ['name' => '75% Fee',        'discount_percentage' => 25.00, 'fixed_discount_amount' => 0.00, 'description' => '25% discount'],
            ['name' => '25% Fee',        'discount_percentage' => 75.00, 'fixed_discount_amount' => 0.00, 'description' => '75% discount'],
        ];
        foreach ($categories as $category) {
            StudentCategory::updateOrCreate(['name' => $category['name']], $category);
        }
        $this->command->info('✅ Student Categories seeded.');

        // Payment Methods (linked to Chart of Accounts)
        $cashAccount  = ChartOfAccount::where('code', '1010')->first();
        $bankAccount  = ChartOfAccount::where('code', '1020')->first();
        $momoAccount  = ChartOfAccount::where('code', '1030')->first();

        $methods = [
            ['name' => 'Cash',         'code' => 'cash',         'account_id' => $cashAccount?->id],
            ['name' => 'Bank',         'code' => 'bank',         'account_id' => $bankAccount?->id],
            ['name' => 'Mobile Money', 'code' => 'mobile_money', 'account_id' => $momoAccount?->id],
        ];
        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(['code' => $method['code']], array_merge($method, ['is_active' => true]));
        }
        $this->command->info('✅ Payment Methods seeded.');

        // Fee Types (linked to Revenue accounts)
        $feeTypes = [
            ['name' => 'Tuition Fee',      'code' => 'tuition',      'account_code' => '4010'],
            ['name' => 'Registration Fee', 'code' => 'registration',  'account_code' => '4020'],
            ['name' => 'Exam Fee',         'code' => 'exam',          'account_code' => '4030'],
            ['name' => 'Transport Fee',    'code' => 'transport',     'account_code' => '4040'],
            ['name' => 'Book Fee',         'code' => 'books',         'account_code' => '4050'],
            ['name' => 'Uniform Fee',      'code' => 'uniform',       'account_code' => '4060'],
            ['name' => 'Other Fees',       'code' => 'other',         'account_code' => '4070'],
        ];
        foreach ($feeTypes as $feeType) {
            $account = ChartOfAccount::where('code', $feeType['account_code'])->first();
            FeeType::updateOrCreate(['code' => $feeType['code']], [
                'name'       => $feeType['name'],
                'code'       => $feeType['code'],
                'account_id' => $account?->id,
            ]);
        }
        $this->command->info('✅ Fee Types seeded.');
    }
}
