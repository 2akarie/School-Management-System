<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Term;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AcademicController extends Controller
{
    public function index(): Response
    {
        $classes = SchoolClass::with(['sections', 'students'])->orderBy('numeric_grade')->get();
        $subjects = Subject::orderBy('name')->get();
        $academicYears = AcademicYear::with('terms')->get();

        return Inertia::render('Academics/Index', [
            'classes' => $classes,
            'subjects' => $subjects,
            'academicYears' => $academicYears,
        ]);
    }

    /**
     * Store a new school class with smart code and grade generation.
     */
    public function storeClass(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'numeric_grade' => 'nullable|integer|min:1|max:50',
            'sections' => 'nullable|string|max:255',
        ]);

        $name = trim($validated['name']);

        // Auto-generate code if missing
        if (empty($validated['code'])) {
            $words = explode(' ', $name);
            if (count($words) > 1) {
                $code = strtoupper(substr($words[0], 0, 1) . preg_replace('/\D/', '', $words[1]));
                if (empty($code) || strlen($code) < 2) {
                    $code = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 2));
                }
            } else {
                $code = strtoupper(substr($name, 0, 4));
            }
            $baseCode = $code ?: 'CLS';
            $code = $baseCode;
            $counter = 1;
            while (SchoolClass::where('code', $code)->exists()) {
                $code = $baseCode . '-' . $counter++;
            }
        } else {
            $code = strtoupper(trim($validated['code']));
            if (SchoolClass::where('code', $code)->exists()) {
                return redirect()->back()->with('error', "Class code '{$code}' hore ayaa loo isticmaalay. Fadlan dooro code kale.");
            }
        }

        // Auto-calculate numeric grade
        $numericGrade = !empty($validated['numeric_grade'])
            ? (int)$validated['numeric_grade']
            : ((int)preg_replace('/\D/', '', $name) ?: ((int)SchoolClass::max('numeric_grade') + 1));

        $schoolClass = SchoolClass::create([
            'name' => $name,
            'code' => $code,
            'numeric_grade' => $numericGrade,
        ]);

        // Create default sections
        if (!empty($validated['sections'])) {
            $sectionNames = array_map('trim', explode(',', $validated['sections']));
            foreach ($sectionNames as $secName) {
                if ($secName !== '') {
                    $formattedName = str_starts_with(strtolower($secName), 'section') ? $secName : "Section {$secName}";
                    Section::create([
                        'school_class_id' => $schoolClass->id,
                        'name' => $formattedName,
                        'capacity' => 40,
                    ]);
                }
            }
        } else {
            Section::create([
                'school_class_id' => $schoolClass->id,
                'name' => 'Section A',
                'capacity' => 40,
            ]);
        }

        AuditLogService::log(
            action: 'class_created',
            module: 'academics',
            recordType: SchoolClass::class,
            recordId: (string)$schoolClass->id,
            newValues: ['name' => $schoolClass->name, 'code' => $schoolClass->code]
        );

        return redirect()->back()->with('success', "Fasalka '{$schoolClass->name}' ({$schoolClass->code}) si guul leh ayaa loo abuuray.");
    }

    /**
     * Store a new section for a class.
     */
    public function storeSection(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'nullable|integer|min:1|max:200',
        ]);

        $formattedName = str_starts_with(strtolower(trim($validated['name'])), 'section')
            ? trim($validated['name'])
            : "Section " . trim($validated['name']);

        Section::create([
            'school_class_id' => $schoolClass->id,
            'name' => $formattedName,
            'capacity' => $validated['capacity'] ?? 40,
        ]);

        return redirect()->back()->with('success', "{$formattedName} ayaa lagu daray fasalka {$schoolClass->name}.");
    }

    /**
     * Delete a class if it has no active students.
     */
    public function destroyClass(SchoolClass $schoolClass)
    {
        $studentsCount = $schoolClass->students()->count();
        if ($studentsCount > 0) {
            return redirect()->back()->with('error', "Fasalka '{$schoolClass->name}' lama tirtiri karo sababtoo ah waxaa ku jira {$studentsCount} arday.");
        }

        $schoolClass->delete();

        return redirect()->back()->with('success', "Fasalka '{$schoolClass->name}' waa la tirtiray.");
    }

    /**
     * Store a new curriculum subject with smart code generation.
     */
    public function storeSubject(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'type' => 'nullable|in:core,elective',
        ]);

        $name = trim($validated['name']);

        if (empty($validated['code'])) {
            $cleanLetters = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 4));
            $baseCode = $cleanLetters ?: 'SUB';
            $count = Subject::count() + 1;
            $code = "{$baseCode}-0{$count}";
            while (Subject::where('code', $code)->exists()) {
                $count++;
                $code = "{$baseCode}-0{$count}";
            }
        } else {
            $code = strtoupper(trim($validated['code']));
            if (Subject::where('code', $code)->exists()) {
                return redirect()->back()->with('error', "Subject code '{$code}' hore ayaa loo isticmaalay. Fadlan dooro code kale.");
            }
        }

        $subject = Subject::create([
            'name' => $name,
            'code' => $code,
            'type' => $validated['type'] ?? 'core',
        ]);

        AuditLogService::log(
            action: 'subject_created',
            module: 'academics',
            recordType: Subject::class,
            recordId: (string)$subject->id,
            newValues: ['name' => $subject->name, 'code' => $subject->code]
        );

        return redirect()->back()->with('success', "Maadada '{$subject->name}' ({$subject->code}) si guul leh ayaa loo kordhiyay.");
    }

    /**
     * Delete a subject.
     */
    public function destroySubject(Subject $subject)
    {
        $subject->delete();

        return redirect()->back()->with('success', "Maadada '{$subject->name}' waa la tirtiray.");
    }
}
