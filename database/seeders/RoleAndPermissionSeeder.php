<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Students
            'view students', 'create students', 'edit students', 'delete students',
            // Parents & Guardians
            'view guardians', 'create guardians', 'edit guardians',
            // Fees
            'view fees', 'create fees', 'edit fees', 'delete fees',
            // Payments
            'view payments', 'create payments', 'void payments',
            // Finance
            'view finance', 'view accounting', 'create journal', 'approve journal',
            // Chart of Accounts
            'view chart-of-accounts', 'create chart-of-accounts', 'edit chart-of-accounts',
            // Expenses
            'view expenses', 'create expenses', 'approve expenses', 'void expenses',
            // Payroll
            'view payroll', 'create payroll', 'approve payroll',
            'create salary-advance', 'approve salary-advance', 'void salary-advance',
            // Employees
            'view employees', 'create employees', 'edit employees', 'delete employees',
            // Reports
            'view reports', 'view financial-reports', 'export reports',
            // Users & Permissions
            'view users', 'create users', 'edit users', 'delete users',
            'manage permissions',
            // Audit Logs
            'view audit-logs',
            // Settings
            'manage settings',
            // Attendance
            'view attendance', 'manage attendance',
            // Exams
            'view exams', 'manage exams', 'enter results',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ─── ROLES ──────────────────────────────────────────────────────────────
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $schoolAdmin = Role::firstOrCreate(['name' => 'School Administrator', 'guard_name' => 'web']);
        $schoolAdmin->syncPermissions(Permission::whereNotIn('name', ['manage permissions'])->get());

        $principal = Role::firstOrCreate(['name' => 'Principal', 'guard_name' => 'web']);
        $principal->syncPermissions([
            'view students', 'create students', 'edit students',
            'view guardians',
            'view payments',
            'view finance', 'view accounting',
            'view expenses', 'approve expenses',
            'view payroll', 'approve payroll', 'approve salary-advance',
            'view employees',
            'view reports', 'view financial-reports', 'export reports',
            'view audit-logs',
            'view attendance', 'manage attendance',
            'view exams', 'manage exams',
        ]);

        $financeManager = Role::firstOrCreate(['name' => 'Finance Manager', 'guard_name' => 'web']);
        $financeManager->syncPermissions([
            'view students',
            'view fees', 'create fees', 'edit fees',
            'view payments', 'create payments', 'void payments',
            'view finance', 'view accounting', 'create journal', 'approve journal',
            'view chart-of-accounts', 'create chart-of-accounts', 'edit chart-of-accounts',
            'view expenses', 'create expenses', 'approve expenses', 'void expenses',
            'view payroll', 'create payroll', 'approve payroll',
            'create salary-advance', 'approve salary-advance', 'void salary-advance',
            'view employees',
            'view reports', 'view financial-reports', 'export reports',
            'view audit-logs',
        ]);

        $accountant = Role::firstOrCreate(['name' => 'Accountant', 'guard_name' => 'web']);
        $accountant->syncPermissions([
            'view students',
            'view fees',
            'view payments',
            'view finance', 'view accounting', 'create journal',
            'view chart-of-accounts',
            'view expenses', 'create expenses',
            'view payroll',
            'view reports', 'view financial-reports', 'export reports',
        ]);

        $cashier = Role::firstOrCreate(['name' => 'Cashier', 'guard_name' => 'web']);
        $cashier->syncPermissions([
            'view students',
            'view fees',
            'view payments', 'create payments',
            'view reports',
        ]);

        $hrManager = Role::firstOrCreate(['name' => 'HR Manager', 'guard_name' => 'web']);
        $hrManager->syncPermissions([
            'view employees', 'create employees', 'edit employees',
            'view payroll', 'create payroll',
            'create salary-advance', 'approve salary-advance',
            'view attendance', 'manage attendance',
            'view reports',
        ]);

        $teacher = Role::firstOrCreate(['name' => 'Teacher', 'guard_name' => 'web']);
        $teacher->syncPermissions([
            'view students',
            'view attendance', 'manage attendance',
            'view exams', 'enter results',
        ]);

        $receptionist = Role::firstOrCreate(['name' => 'Receptionist', 'guard_name' => 'web']);
        $receptionist->syncPermissions([
            'view students', 'create students', 'edit students',
            'view guardians', 'create guardians',
            'view payments', 'create payments',
        ]);

        $this->command->info('✅ Roles and Permissions seeded successfully.');
    }
}
