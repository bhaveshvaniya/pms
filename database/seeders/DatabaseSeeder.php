<?php

namespace Database\Seeders;

use App\Models\BudgetItem;
use App\Models\Meeting;
use App\Models\Project;
use App\Models\ProjectCall;
use App\Models\Task;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $manager = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        $dev1 = User::create([
            'name' => 'John Developer',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'member',
        ]);

        $dev2 = User::create([
            'name' => 'Alice Designer',
            'email' => 'alice@example.com',
            'password' => Hash::make('password'),
            'role' => 'member',
        ]);

        // Create Projects
        $project1 = Project::create([
            'name' => 'Website Redesign',
            'description' => 'Complete overhaul of the company website with modern UI/UX design and improved performance.',
            'status' => 'active',
            'priority' => 'high',
            'start_date' => now()->subMonths(2),
            'end_date' => now()->addMonths(2),
            'budget' => 50000,
            'budget_spent' => 18500,
            'color' => '#6366f1',
            'manager_id' => $manager->id,
            'created_by' => $admin->id,
            'progress' => 45,
        ]);

        $project1->members()->attach([
            $manager->id => ['role' => 'manager'],
            $dev1->id => ['role' => 'developer'],
            $dev2->id => ['role' => 'designer'],
        ]);

        $project2 = Project::create([
            'name' => 'Mobile App v2.0',
            'description' => 'Launch the second version of our mobile application with new features and bug fixes.',
            'status' => 'active',
            'priority' => 'urgent',
            'start_date' => now()->subMonth(),
            'end_date' => now()->addMonths(3),
            'budget' => 80000,
            'budget_spent' => 22000,
            'color' => '#10b981',
            'manager_id' => $admin->id,
            'created_by' => $admin->id,
            'progress' => 30,
        ]);

        $project2->members()->attach([
            $admin->id => ['role' => 'manager'],
            $dev1->id => ['role' => 'developer'],
        ]);

        $project3 = Project::create([
            'name' => 'Marketing Campaign Q1',
            'description' => 'Q1 digital marketing campaign across social media and email channels.',
            'status' => 'completed',
            'priority' => 'medium',
            'start_date' => now()->subMonths(4),
            'end_date' => now()->subMonth(),
            'budget' => 15000,
            'budget_spent' => 14200,
            'color' => '#f59e0b',
            'manager_id' => $manager->id,
            'created_by' => $manager->id,
            'progress' => 100,
        ]);

        // Create Tasks for Project 1
        $tasks = [
            ['title' => 'UI/UX Design Mockups', 'status' => 'done', 'priority' => 'high', 'assigned_to' => $dev2->id, 'progress' => 100],
            ['title' => 'Frontend Development', 'status' => 'in_progress', 'priority' => 'high', 'assigned_to' => $dev1->id, 'progress' => 60],
            ['title' => 'Backend API Integration', 'status' => 'in_progress', 'priority' => 'high', 'assigned_to' => $dev1->id, 'progress' => 40],
            ['title' => 'SEO Optimization', 'status' => 'todo', 'priority' => 'medium', 'assigned_to' => $dev2->id, 'progress' => 0],
            ['title' => 'Performance Testing', 'status' => 'todo', 'priority' => 'medium', 'assigned_to' => null, 'progress' => 0],
            ['title' => 'User Acceptance Testing', 'status' => 'review', 'priority' => 'high', 'assigned_to' => $manager->id, 'progress' => 80],
        ];

        foreach ($tasks as $i => $taskData) {
            Task::create(array_merge($taskData, [
                'project_id' => $project1->id,
                'created_by' => $admin->id,
                'due_date' => now()->addDays(rand(5, 60)),
                'estimated_hours' => rand(8, 40),
                'order' => $i + 1,
            ]));
        }

        // Time Entries
        foreach ([$dev1, $dev2, $manager] as $user) {
            for ($i = 0; $i < 5; $i++) {
                $start = now()->subDays(rand(1, 30))->setHour(rand(9, 15));
                $mins = rand(60, 240);
                TimeEntry::create([
                    'project_id' => $project1->id,
                    'user_id' => $user->id,
                    'description' => 'Working on ' . ['frontend', 'backend', 'design', 'testing', 'meetings'][rand(0, 4)],
                    'started_at' => $start,
                    'ended_at' => (clone $start)->addMinutes($mins),
                    'duration_minutes' => $mins,
                    'is_billable' => rand(0, 1),
                    'hourly_rate' => rand(50, 150),
                ]);
            }
        }

        // Meetings
        Meeting::create([
            'project_id' => $project1->id,
            'title' => 'Weekly Standup',
            'description' => 'Regular team sync to discuss progress and blockers',
            'scheduled_at' => now()->addDays(2)->setHour(10),
            'duration_minutes' => 30,
            'type' => 'online',
            'status' => 'scheduled',
            'meeting_link' => 'https://meet.google.com/example',
            'created_by' => $manager->id,
        ])->attendees()->attach([$admin->id, $dev1->id, $dev2->id], ['status' => 'accepted']);

        Meeting::create([
            'project_id' => $project1->id,
            'title' => 'Design Review',
            'description' => 'Review latest design mockups with stakeholders',
            'scheduled_at' => now()->subDays(5)->setHour(14),
            'duration_minutes' => 60,
            'type' => 'in_person',
            'status' => 'completed',
            'notes' => 'Approved color scheme and typography. Need to revise mobile layouts.',
            'action_items' => '1. Update mobile layouts\n2. Prepare style guide',
            'created_by' => $manager->id,
        ])->attendees()->attach([$admin->id, $dev2->id], ['status' => 'accepted']);

        // Calls
        ProjectCall::create([
            'project_id' => $project1->id,
            'title' => 'Client Check-in',
            'description' => 'Monthly progress call with client',
            'started_at' => now()->subDays(3)->setHour(11),
            'duration_minutes' => 45,
            'type' => 'client',
            'status' => 'completed',
            'notes' => 'Client happy with progress. Requested minor navigation changes.',
            'created_by' => $manager->id,
        ])->participants()->attach([$manager->id, $admin->id]);

        // Budget Items
        $budgetItems = [
            ['name' => 'UI/UX Design Contract', 'category' => 'labor', 'type' => 'expense', 'estimated_amount' => 8000, 'actual_amount' => 7500, 'status' => 'paid', 'vendor' => 'Design Studio Co.'],
            ['name' => 'Frontend Development', 'category' => 'labor', 'type' => 'expense', 'estimated_amount' => 15000, 'actual_amount' => 0, 'status' => 'approved', 'vendor' => 'Dev Agency'],
            ['name' => 'Figma License', 'category' => 'software', 'type' => 'expense', 'estimated_amount' => 500, 'actual_amount' => 480, 'status' => 'paid', 'vendor' => 'Figma'],
            ['name' => 'Server Infrastructure', 'category' => 'hardware', 'type' => 'expense', 'estimated_amount' => 3000, 'actual_amount' => 2800, 'status' => 'paid', 'vendor' => 'AWS'],
            ['name' => 'Client Advance Payment', 'category' => 'other', 'type' => 'income', 'estimated_amount' => 25000, 'actual_amount' => 25000, 'status' => 'paid', 'vendor' => null],
        ];

        foreach ($budgetItems as $item) {
            BudgetItem::create(array_merge($item, [
                'project_id' => $project1->id,
                'created_by' => $admin->id,
                'date' => now()->subDays(rand(5, 60)),
                'description' => null,
                'invoice_number' => 'INV-' . rand(1000, 9999),
            ]));
        }
    }
}
