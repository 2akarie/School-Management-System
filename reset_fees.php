<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;
use App\Models\StudentFee;
use App\Models\FeeType;
use App\Models\AcademicYear;
use App\Models\Term;

$feeType = FeeType::where('code', 'tuition')->first();
$year = AcademicYear::first();
$term = Term::first();

if (!$feeType || !$year || !$term) {
    die("Required setup missing.\n");
}

$students = Student::all();

foreach ($students as $student) {
    // Delete existing paid fees for this test to be clean
    StudentFee::where('student_id', $student->id)->delete();
    
    // Create new unpaid fee
    $dueAmount = rand(100, 450);
    $paidAmount = 450 - $dueAmount;
    
    StudentFee::create([
        'student_id' => $student->id,
        'academic_year_id' => $year->id,
        'term_id' => $term->id,
        'fee_type_id' => $feeType->id,
        'gross_amount' => 450,
        'discount_amount' => 0,
        'net_amount' => 450,
        'paid_amount' => $paidAmount,
        'due_amount' => $dueAmount,
        'status' => $paidAmount > 0 ? 'partial' : 'unpaid',
        'due_date' => now()->addDays(5)
    ]);
    
    echo "Created fee for {$student->first_name} {$student->last_name}: \${$dueAmount} due.\n";
}

echo "All student fees reset to unpaid/partial!\n";
