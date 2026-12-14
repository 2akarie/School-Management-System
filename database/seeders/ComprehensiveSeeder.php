<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ChartOfAccount;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\FeeStructure;
use App\Models\FeeType;
use App\Models\Guardian;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Payroll;
use App\Models\SalaryAdvance;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentCategory;
use App\Models\StudentFee;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use App\Services\AccountingService;
use App\Services\FeePaymentService;
use App\Services\PayrollService;
use Illuminate\Database\Seeder;

class ComprehensiveSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Run Base Seeders
        $this->call([
            ChartOfAccountsSeeder::class,
            RoleAndPermissionSeeder::class,
            SchoolSettingsSeeder::class,
            AdminUserSeeder::class,
        ]);

        // 2. Additional Classes & Sections
        $class1 = SchoolClass::firstOrCreate(['code' => 'G1'], ['name' => 'Grade 1', 'numeric_grade' => 1]);
        $class2 = SchoolClass::firstOrCreate(['code' => 'G2'], ['name' => 'Grade 2', 'numeric_grade' => 2]);
        $class3 = SchoolClass::firstOrCreate(['code' => 'G3'], ['name' => 'Grade 3', 'numeric_grade' => 3]);

        $sectionA = Section::firstOrCreate(['school_class_id' => $class1->id, 'name' => 'Section A'], ['capacity' => 30]);
        $sectionB = Section::firstOrCreate(['school_class_id' => $class1->id, 'name' => 'Section B'], ['capacity' => 30]);

        Subject::firstOrCreate(['code' => 'MATH-01'], ['name' => 'Mathematics', 'type' => 'core']);
        Subject::firstOrCreate(['code' => 'ENG-01'], ['name' => 'English Language', 'type' => 'core']);
        Subject::firstOrCreate(['code' => 'SCI-01'], ['name' => 'General Science', 'type' => 'core']);
        Subject::firstOrCreate(['code' => 'ART-01'], ['name' => 'Fine Arts', 'type' => 'elective']);

        $academicYear = AcademicYear::where('is_current', true)->first() ?? AcademicYear::first();
        $term = Term::where('is_current', true)->first() ?? Term::first();
        $categoryFull = StudentCategory::where('name', 'Full Fee')->first() ?? StudentCategory::first();
        $categoryScholarship = StudentCategory::where('name', 'Free / Scholarship')->first() ?? StudentCategory::first();

        // 3. Guardians & Students
        $studentsData = [
            ['id_num' => 'STU-1001', 'adm_num' => 'ADM-1001', 'first' => 'Ayan', 'last' => 'Mohamud', 'gender' => 'female', 'guardian_first' => 'Mohamud', 'guardian_last' => 'Ali', 'phone' => '0615112233', 'class' => $class1, 'sec' => $sectionA, 'cat' => $categoryFull],
            ['id_num' => 'STU-1002', 'adm_num' => 'ADM-1002', 'first' => 'Hassan', 'last' => 'Ibrahim', 'gender' => 'male', 'guardian_first' => 'Ibrahim', 'guardian_last' => 'Omar', 'phone' => '0615223344', 'class' => $class1, 'sec' => $sectionA, 'cat' => $categoryFull],
            ['id_num' => 'STU-1003', 'adm_num' => 'ADM-1003', 'first' => 'Fatima', 'last' => 'Abdi', 'gender' => 'female', 'guardian_first' => 'Abdi', 'guardian_last' => 'Kadir', 'phone' => '0615334455', 'class' => $class1, 'sec' => $sectionB, 'cat' => $categoryScholarship],
            ['id_num' => 'STU-1004', 'adm_num' => 'ADM-1004', 'first' => 'Bilal', 'last' => 'Ahmed', 'gender' => 'male', 'guardian_first' => 'Ahmed', 'guardian_last' => 'Nur', 'phone' => '0615445566', 'class' => $class2, 'sec' => null, 'cat' => $categoryFull],
            ['id_num' => 'STU-1005', 'adm_num' => 'ADM-1005', 'first' => 'Zahra', 'last' => 'Yusuf', 'gender' => 'female', 'guardian_first' => 'Yusuf', 'guardian_last' => 'Jama', 'phone' => '0615556677', 'class' => $class3, 'sec' => null, 'cat' => $categoryFull],
        ];

        $feePaymentService = new FeePaymentService(new AccountingService());
        $paymentMethodCash = PaymentMethod::where('code', 'CASH')->first() ?? PaymentMethod::first();
        $feeTypeTuition = FeeType::where('code', 'TUI')->first() ?? FeeType::first();

        foreach ($studentsData as $data) {
            $guardian = Guardian::create([
                'first_name' => $data['guardian_first'],
                'last_name' => $data['guardian_last'],
                'phone' => $data['phone'],
                'relationship' => 'Parent',
            ]);

            $student = Student::create([
                'student_id_number' => $data['id_num'],
                'admission_number' => $data['adm_num'],
                'first_name' => $data['first'],
                'last_name' => $data['last'],
                'gender' => $data['gender'],
                'dob' => '2015-05-10',
                'guardian_id' => $guardian->id,
                'school_class_id' => $data['class']->id,
                'section_id' => $data['sec']?->id,
                'academic_year_id' => $academicYear->id,
                'student_category_id' => $data['cat']?->id,
                'admission_date' => '2025-09-01',
                'status' => 'active',
            ]);

            // Assign Fee
            $studentFee = StudentFee::create([
                'student_id' => $student->id,
                'academic_year_id' => $academicYear->id,
                'term_id' => $term->id,
                'fee_type_id' => $feeTypeTuition->id,
                'gross_amount' => 450.00,
                'discount_amount' => $data['cat']->id === $categoryScholarship->id ? 450.00 : 0.00,
                'net_amount' => $data['cat']->id === $categoryScholarship->id ? 0.00 : 450.00,
                'paid_amount' => 0.00,
                'due_amount' => $data['cat']->id === $categoryScholarship->id ? 0.00 : 450.00,
                'status' => $data['cat']->id === $categoryScholarship->id ? 'paid' : 'unpaid',
            ]);

            // Process demo payment for first student
            if ($data['id_num'] === 'STU-1001') {
                $feePaymentService->processPayment([
                    'student_fee_id' => $studentFee->id,
                    'amount' => 450.00,
                    'payment_method_id' => $paymentMethodCash->id,
                    'description' => 'Full Term 1 Tuition Fee Paid',
                ]);
            } elseif ($data['id_num'] === 'STU-1002') {
                $feePaymentService->processPayment([
                    'student_fee_id' => $studentFee->id,
                    'amount' => 200.00,
                    'payment_method_id' => $paymentMethodCash->id,
                    'description' => 'Partial Tuition Payment',
                ]);
            }
        }

        // 4. Employees & Payroll
        $employee1 = Employee::create([
            'employee_code' => 'EMP-001',
            'first_name' => 'Mohamed',
            'last_name' => 'Farah',
            'designation' => 'Senior Mathematics Teacher',
            'department' => 'Academics',
            'basic_salary' => 850.00,
            'status' => 'active',
        ]);

        $employee2 = Employee::create([
            'employee_code' => 'EMP-002',
            'first_name' => 'Amina',
            'last_name' => 'Hussein',
            'designation' => 'School Accountant',
            'department' => 'Finance',
            'basic_salary' => 950.00,
            'status' => 'active',
        ]);

        $payrollService = new PayrollService(new AccountingService());
        
        // Disburse salary advance to Employee 1
        $payrollService->processSalaryAdvance([
            'employee_id' => $employee1->id,
            'amount' => 200.00,
            'payment_method_id' => $paymentMethodCash->id,
            'request_date' => now()->subDays(10)->toDateString(),
            'reason' => 'Emergency medical advance',
        ]);

        // Process Payroll for Employee 2
        $payrollService->processPayroll([
            'employee_id' => $employee2->id,
            'month' => (int)now()->format('m'),
            'year' => (int)now()->format('Y'),
            'basic_salary' => 950.00,
            'total_allowances' => 100.00,
            'total_deductions' => 0.00,
            'advance_deducted' => 0.00,
            'payment_method_id' => $paymentMethodCash->id,
            'payment_date' => now()->toDateString(),
        ]);
    }
}
