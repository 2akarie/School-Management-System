<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@school.com'],
            [
                'name'     => 'System Administrator',
                'email'    => 'admin@school.com',
                'phone'    => '+1 555 000 0001',
                'status'   => 'active',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('Super Admin');

        $finance = User::updateOrCreate(
            ['email' => 'finance@school.com'],
            [
                'name'     => 'Finance Manager',
                'email'    => 'finance@school.com',
                'phone'    => '+1 555 000 0002',
                'status'   => 'active',
                'password' => Hash::make('password'),
            ]
        );
        $finance->assignRole('Finance Manager');

        $cashier = User::updateOrCreate(
            ['email' => 'cashier@school.com'],
            [
                'name'     => 'Front Desk Cashier',
                'email'    => 'cashier@school.com',
                'phone'    => '+1 555 000 0003',
                'status'   => 'active',
                'password' => Hash::make('password'),
            ]
        );
        $cashier->assignRole('Cashier');

        $this->command->info('✅ Admin users seeded. Login: admin@school.com / password');
    }
}
