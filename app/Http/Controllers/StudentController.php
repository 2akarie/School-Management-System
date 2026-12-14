<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentCategory;
use App\Models\StudentFee;
use App\Models\Term;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Student::with(['schoolClass', 'section', 'guardian', 'studentCategory', 'guardianMessages']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id_number', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->input('school_class_id'));
        }

        $students = $query->orderBy('first_name')->get();
        $classes = SchoolClass::all();
        $sections = Section::all();
        $categories = StudentCategory::all();

        return Inertia::render('Students/Index', [
            'students' => $students,
            'classes' => $classes,
            'sections' => $sections,
            'categories' => $categories,
            'filters' => $request->only(['search', 'school_class_id']),
        ]);
    }

    /**
     * Archived / withdrawn students (soft-deleted records) with full history.
     */
    public function archived(Request $request): Response
    {
        $query = Student::onlyTrashed()->with([
            'schoolClass',
            'section',
            'guardian',
            'studentCategory',
            'studentFees.feeType',
            'studentFees.payments.paymentMethod',
        ]);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id_number', 'like', "%{$search}%");
            });
        }

        $archivedStudents = $query->orderBy('deleted_at', 'desc')->get();

        return Inertia::render('Students/Archived', [
            'archivedStudents' => $archivedStudents,
            'filters' => $request->only(['search']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'school_class_id' => 'required|exists:school_classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'student_category_id' => 'nullable|exists:student_categories,id',
            'fee_type' => 'nullable|in:full,half,free',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'required|string|max:255',
        ]);

        $guardianNames = explode(' ', $validated['guardian_name'], 2);
        $guardian = Guardian::create([
            'first_name' => $guardianNames[0],
            'last_name' => $guardianNames[1] ?? 'Guardian',
            'phone' => $validated['guardian_phone'],
            'relationship' => 'Parent',
        ]);

        $academicYear = AcademicYear::where('is_current', true)->first() ?? AcademicYear::first();
        $nextId = Student::withTrashed()->count() + 1001;

        $student = Student::create([
            'student_id_number' => "STU-{$nextId}",
            'admission_number' => "ADM-{$nextId}",
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'gender' => $validated['gender'],
            'dob' => $validated['dob'],
            'guardian_id' => $guardian->id,
            'school_class_id' => $validated['school_class_id'],
            'section_id' => $validated['section_id'] ?? null,
            'academic_year_id' => $academicYear->id,
            'student_category_id' => $validated['student_category_id'] ?? null,
            'fee_type' => $validated['fee_type'] ?? 'full',
            'admission_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        AuditLogService::log(
            action: 'student_registered',
            module: 'students',
            recordType: Student::class,
            recordId: (string)$student->id,
            newValues: ['name' => "{$student->first_name} {$student->last_name}"]
        );

        // Auto-generate Tuition Fee billing record so student appears in Fee Collection
        $term = Term::where('is_current', true)->first() ?? Term::first();
        $feeTypeTuition = FeeType::where('code', 'tuition')->first() ?? FeeType::first();

        $grossAmount = 450.00;
        $discountAmount = 0.00;
        $feeTypeVal = $validated['fee_type'] ?? 'full';

        if ($feeTypeVal === 'free') {
            $discountAmount = 450.00;
        } elseif ($feeTypeVal === 'half') {
            $discountAmount = 225.00;
        }
        $netAmount = max(0, $grossAmount - $discountAmount);

        if ($feeTypeTuition && $term) {
            StudentFee::create([
                'student_id' => $student->id,
                'academic_year_id' => $academicYear->id,
                'term_id' => $term->id,
                'fee_type_id' => $feeTypeTuition->id,
                'gross_amount' => $grossAmount,
                'discount_amount' => $discountAmount,
                'net_amount' => $netAmount,
                'paid_amount' => 0.00,
                'due_amount' => $netAmount,
                'status' => $netAmount == 0 ? 'paid' : 'unpaid',
            ]);
        }

        $student->load(['schoolClass', 'guardian']);

        return redirect()->back()
            ->with('registeredStudent', [
                'id' => $student->id,
                'name' => "{$student->first_name} {$student->last_name}",
                'student_id_number' => $student->student_id_number,
                'admission_number' => $student->admission_number,
                'class_name' => $student->schoolClass?->name ?? 'N/A',
                'fee_type' => $student->fee_type,
                'guardian_name' => "{$guardian->first_name} {$guardian->last_name}",
                'guardian_phone' => $guardian->phone,
                'guardian_email' => $guardian->email,
            ])
            ->with('success', "Ardayga {$student->first_name} {$student->last_name} si guul leh ayaa loo diwaangeliyay (ID: {$student->student_id_number}).");
    }

    /**
     * Withdraw (soft-archive) a student — data is NEVER permanently deleted.
     * The student's record, payment history, and all financial data remain intact.
     */
    public function withdraw(Request $request, Student $student)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
            'withdrawal_date' => 'nullable|date',
        ]);

        // Update status to withdrawn first
        $student->update([
            'status' => 'withdrawn',
        ]);

        AuditLogService::log(
            action: 'student_withdrawn',
            module: 'students',
            recordType: Student::class,
            recordId: (string)$student->id,
            newValues: [
                'reason' => $validated['reason'],
                'withdrawal_date' => $validated['withdrawal_date'] ?? now()->toDateString(),
            ]
        );

        // Soft delete — moves to archive, fully recoverable
        $student->delete();

        return redirect()->back()->with('success', "Student {$student->first_name} {$student->last_name} has been archived. All records are preserved and can be restored anytime.");
    }

    /**
     * Restore a previously archived/withdrawn student — full recovery.
     */
    public function restore(Request $request, int $id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);

        $student->restore();
        $student->update(['status' => 'active']);

        AuditLogService::log(
            action: 'student_restored',
            module: 'students',
            recordType: Student::class,
            recordId: (string)$student->id,
            newValues: ['restored_by' => 'admin', 'restored_at' => now()->toIsoString()]
        );

        return redirect()->back()->with('success', "Student {$student->first_name} {$student->last_name} has been fully restored and re-activated.");
    }
}
