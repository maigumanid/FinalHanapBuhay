<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\WorkerApproval;
use App\Models\WorkerProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@hanapbuhay.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'status'   => 'active',
            ]
        );

        // Sample client
        User::firstOrCreate(
            ['email' => 'client@hanapbuhay.com'],
            [
                'name'     => 'Sample Client',
                'password' => Hash::make('client123'),
                'role'     => 'client',
                'status'   => 'active',
            ]
        );

        // Sample worker (approved)
        $worker = User::firstOrCreate(
            ['email' => 'worker@hanapbuhay.com'],
            [
                'name'     => 'Sample Worker',
                'password' => Hash::make('worker123'),
                'role'     => 'worker',
                'status'   => 'active',
            ]
        );

        WorkerProfile::firstOrCreate(
            ['user_id' => $worker->id],
            [
                'bio'   => 'Experienced handyman available for various home services.',
                'city'  => 'Davao City',
                'phone' => '09171234567',
            ]
        );

        WorkerApproval::firstOrCreate(
            ['worker_id' => $worker->id],
            [
                'admin_id'    => $admin->id,
                'status'      => 'approved',
                'reviewed_at' => now(),
            ]
        );

        // Sample services for the worker
        $repairs  = ServiceCategory::where('name', 'Repairs')->first();
        $home     = ServiceCategory::where('name', 'Home Services')->first();

        if ($repairs) {
            Service::firstOrCreate(
                ['worker_id' => $worker->id, 'title' => 'Plumbing Repair'],
                [
                    'category_id' => $repairs->id,
                    'description' => 'Install, repair, and maintain plumbing systems including pipes and fixtures.',
                    'price'       => 500.00,
                    'price_type'  => 'hourly',
                    'is_available' => true,
                ]
            );
        }

        if ($home) {
            Service::firstOrCreate(
                ['worker_id' => $worker->id, 'title' => 'House Cleaning'],
                [
                    'category_id' => $home->id,
                    'description' => 'Deep cleaning of residential homes, rooms, and common areas.',
                    'price'       => 800.00,
                    'price_type'  => 'fixed',
                    'is_available' => true,
                ]
            );
        }
    }
}
