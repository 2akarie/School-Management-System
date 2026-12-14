<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;
use App\Models\StudentFee;
use App\Models\FeeType;
use App\Models\AcademicYear;
use App\Models\Term;

$students = Student::all();
echo "Students in DB: " . $students->count() . "\n";
foreach ($students as $s) {
    echo "  - [{$s->id}] {$s->first_name} {$s->last_name} | guardian_id: {$s->guardian_id}\n";
}

$feeType = FeeType::where('code', 'TUI')->first();
echo "\nFeeType TUI: " . ($feeType ? "{$feeType->id} - {$feeType->name}" : "NOT FOUND") . "\n";

$year = AcademicYear::first();
echo "AcademicYear: " . ($year ? "{$year->id} - {$year->name}" : "NOT FOUND") . "\n";

$term = Term::first();
echo "Term: " . ($term ? "{$term->id} - {$term->name}" : "NOT FOUND") . "\n";
