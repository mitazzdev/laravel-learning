<?php

namespace Database\Seeders;

use App\Models\ClientProject;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        ClientProject::query()->updateOrCreate(
            ['name' => 'Service Booking Portal'],
            [
                'client_name' => 'Northwind Repair',
                'contact_email' => 'ops@northwind.test',
                'status' => 'in_progress',
                'priority' => 'high',
                'deadline' => now()->addWeeks(3)->toDateString(),
                'progress' => 55,
                'summary' => 'A booking flow for customers, an admin review screen, and status tracking for repair jobs.',
            ],
        );

        ClientProject::query()->updateOrCreate(
            ['name' => 'Internal Knowledge Base'],
            [
                'client_name' => 'BrightDesk Co.',
                'contact_email' => 'team@brightdesk.test',
                'status' => 'review',
                'priority' => 'medium',
                'deadline' => now()->addMonth()->toDateString(),
                'progress' => 80,
                'summary' => 'A searchable content library for company policies, onboarding notes, and support scripts.',
            ],
        );

        if (ClientProject::query()->count() < 6) {
            ClientProject::factory(4)->create();
        }
    }
}
