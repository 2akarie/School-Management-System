<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\SchoolClass;
use App\Models\StudentFee;
use App\Services\FeePaymentService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FeePaymentController extends Controller
{
    public function __construct(
        protected FeePaymentService $feePaymentService
    ) {}

    public function index(Request $request): Response
    {
        $query = StudentFee::with(['student.schoolClass', 'feeType', 'payments.paymentMethod']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $studentFees = $query->orderBy('created_at', 'desc')->get();
        $paymentMethods = PaymentMethod::all();
        $classes = SchoolClass::all();

        return Inertia::render('Finance/Fees/Index', [
            'studentFees' => $studentFees,
            'paymentMethods' => $paymentMethods,
            'classes' => $classes,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_fee_id' => 'required|exists:student_fees,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'reference_number' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $payment = $this->feePaymentService->processPayment($validated);
        $payment->load(['student', 'studentFee.feeType', 'paymentMethod']);

        return redirect()->back()
            ->with('latestPayment', [
                'id' => $payment->id,
                'receipt_number' => $payment->receipt_number,
                'amount' => $payment->amount,
                'payment_date' => $payment->payment_date->format('Y-m-d'),
                'student_name' => $payment->student ? "{$payment->student->first_name} {$payment->student->last_name}" : 'Student',
                'fee_category' => $payment->studentFee?->feeType?->name ?? 'Tuition Fee',
                'payment_method' => $payment->paymentMethod?->name ?? 'Cash',
            ])
            ->with('success', "Payment {$payment->receipt_number} processed successfully.");
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'reference_number' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $updatedPayment = $this->feePaymentService->updatePayment($payment, $validated);

        return redirect()->back()->with('success', "Payment {$updatedPayment->receipt_number} updated and balances recalculated.");
    }

    public function void(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $this->feePaymentService->voidPayment($payment, $validated['reason']);

        return redirect()->back()->with('success', "Payment {$payment->receipt_number} voided and balances reversed.");
    }
}
