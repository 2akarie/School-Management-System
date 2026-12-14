<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Finance\AccountingController;
use App\Http\Controllers\Finance\ExpenseController;
use App\Http\Controllers\Finance\FeePaymentController;
use App\Http\Controllers\Finance\PayrollController;
use App\Http\Controllers\Finance\ReportController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentNotificationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Guardians Module
Route::put('/guardians/{guardian}', [GuardianController::class, 'update'])->name('guardians.update');

// Students Module
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::post('/students/{student}/withdraw', [StudentController::class, 'withdraw'])->name('students.withdraw');
Route::post('/students/{id}/restore', [StudentController::class, 'restore'])->name('students.restore');
Route::get('/students/archived', [StudentController::class, 'archived'])->name('students.archived');
Route::post('/students/{student}/notify', [StudentNotificationController::class, 'store'])->name('students.notify');

// Academics Module
Route::get('/academics', [AcademicController::class, 'index'])->name('academics.index');
Route::post('/academics/classes', [AcademicController::class, 'storeClass'])->name('academics.classes.store');
Route::delete('/academics/classes/{schoolClass}', [AcademicController::class, 'destroyClass'])->name('academics.classes.destroy');
Route::post('/academics/classes/{schoolClass}/sections', [AcademicController::class, 'storeSection'])->name('academics.classes.sections.store');
Route::post('/academics/subjects', [AcademicController::class, 'storeSubject'])->name('academics.subjects.store');
Route::delete('/academics/subjects/{subject}', [AcademicController::class, 'destroySubject'])->name('academics.subjects.destroy');

// Finance & Accounting Module
Route::prefix('finance')->name('finance.')->group(function () {
    Route::get('/accounting', [AccountingController::class, 'index'])->name('accounting.index');
    Route::post('/accounting', [AccountingController::class, 'store'])->name('accounting.store');
    Route::post('/accounting/deposit', [AccountingController::class, 'deposit'])->name('accounting.deposit');

    Route::get('/fees', [FeePaymentController::class, 'index'])->name('fees.index');
    Route::post('/fees/pay', [FeePaymentController::class, 'store'])->name('fees.pay');
    Route::put('/fees/{payment}', [FeePaymentController::class, 'update'])->name('fees.update');
    Route::post('/fees/{payment}/void', [FeePaymentController::class, 'void'])->name('fees.void');
    Route::post('/fees/bulk-notify', [StudentNotificationController::class, 'bulkSendFeeReminders'])->name('fees.bulk-notify');

    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll/advance', [PayrollController::class, 'storeAdvance'])->name('payroll.advance');
    Route::post('/payroll/disburse', [PayrollController::class, 'storePayroll'])->name('payroll.disburse');

    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// Settings Module
Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

// Auth Login
Route::get('/login', function () {
    return Inertia::render('Auth/Login');
})->name('login');
