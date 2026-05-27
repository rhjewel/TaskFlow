<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskAttachment;
use App\Models\TaskComment;
use App\Models\TaskLabel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@taskflow.test'],
            ['name' => 'TaskFlow Admin', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );

        $members = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@taskflow.test'],
            ['name' => 'Omar Rahman', 'email' => 'omar@taskflow.test'],
            ['name' => 'Nina Patel', 'email' => 'nina@taskflow.test'],
        ])->map(fn (array $member) => User::updateOrCreate(
            ['email' => $member['email']],
            ['name' => $member['name'], 'password' => Hash::make('password'), 'email_verified_at' => now()]
        ));

        $labels = collect([
            ['name' => 'Design', 'color' => '#2563eb'],
            ['name' => 'Backend', 'color' => '#16a34a'],
            ['name' => 'QA', 'color' => '#f97316'],
            ['name' => 'Launch', 'color' => '#dc2626'],
        ])->mapWithKeys(fn (array $label) => [
            $label['name'] => TaskLabel::updateOrCreate(['name' => $label['name']], ['color' => $label['color']]),
        ]);

        $projectRows = [
            [
                'name' => 'Website Redesign',
                'description' => 'Refresh the marketing site, improve conversion paths, and tighten the content structure.',
                'status' => 'active',
                'start_date' => now()->subDays(18),
                'end_date' => now()->addDays(24),
                'tasks' => [
                    ['title' => 'Audit current landing pages', 'status' => 'completed', 'priority' => 'high', 'due_date' => now()->subDays(7), 'assignee' => 0, 'labels' => ['Design', 'QA']],
                    ['title' => 'Create homepage wireframes', 'status' => 'in_progress', 'priority' => 'urgent', 'due_date' => now()->addDays(2), 'assignee' => 1, 'labels' => ['Design']],
                    ['title' => 'Implement pricing page layout', 'status' => 'pending', 'priority' => 'high', 'due_date' => now()->addDays(8), 'assignee' => 2, 'labels' => ['Backend']],
                    ['title' => 'QA responsive breakpoints', 'status' => 'pending', 'priority' => 'medium', 'due_date' => now()->addDays(13), 'assignee' => 0, 'labels' => ['QA']],
                ],
            ],
            [
                'name' => 'Mobile App Launch',
                'description' => 'Coordinate beta readiness, release assets, launch checklist, and stakeholder reporting.',
                'status' => 'active',
                'start_date' => now()->subDays(10),
                'end_date' => now()->addDays(35),
                'tasks' => [
                    ['title' => 'Finalize beta tester list', 'status' => 'completed', 'priority' => 'medium', 'due_date' => now()->subDays(3), 'assignee' => 1, 'labels' => ['Launch']],
                    ['title' => 'Prepare app store screenshots', 'status' => 'in_progress', 'priority' => 'high', 'due_date' => now()->addDays(4), 'assignee' => 0, 'labels' => ['Design', 'Launch']],
                    ['title' => 'Review crash analytics setup', 'status' => 'pending', 'priority' => 'urgent', 'due_date' => now()->addDays(1), 'assignee' => 2, 'labels' => ['Backend', 'QA']],
                    ['title' => 'Write release notes', 'status' => 'cancelled', 'priority' => 'low', 'due_date' => now()->addDays(15), 'assignee' => 1, 'labels' => ['Launch']],
                ],
            ],
            [
                'name' => 'Client Onboarding System',
                'description' => 'Build a repeatable onboarding workflow for new client accounts and internal handoffs.',
                'status' => 'completed',
                'start_date' => now()->subDays(45),
                'end_date' => now()->subDays(2),
                'tasks' => [
                    ['title' => 'Map onboarding milestones', 'status' => 'completed', 'priority' => 'medium', 'due_date' => now()->subDays(20), 'assignee' => 0, 'labels' => ['Design']],
                    ['title' => 'Create task templates', 'status' => 'completed', 'priority' => 'high', 'due_date' => now()->subDays(12), 'assignee' => 1, 'labels' => ['Backend']],
                    ['title' => 'Run internal acceptance review', 'status' => 'completed', 'priority' => 'high', 'due_date' => now()->subDays(4), 'assignee' => 2, 'labels' => ['QA']],
                ],
            ],
        ];

        foreach ($projectRows as $projectRow) {
            $project = Project::updateOrCreate(
                ['slug' => Str::slug($projectRow['name'])],
                [
                    'user_id' => $admin->id,
                    'name' => $projectRow['name'],
                    'description' => $projectRow['description'],
                    'status' => $projectRow['status'],
                    'start_date' => $projectRow['start_date']->toDateString(),
                    'end_date' => $projectRow['end_date']->toDateString(),
                ]
            );

            foreach ($members as $index => $member) {
                $project->members()->syncWithoutDetaching([
                    $member->id => ['role' => $index === 0 ? 'project_manager' : 'member'],
                ]);
            }

            ActivityLog::firstOrCreate(
                ['project_id' => $project->id, 'task_id' => null, 'action' => 'project_created'],
                ['user_id' => $admin->id, 'description' => "Created project {$project->name}."]
            );

            foreach ($projectRow['tasks'] as $taskRow) {
                $assignee = $members[$taskRow['assignee']];

                $task = Task::updateOrCreate(
                    ['project_id' => $project->id, 'slug' => Str::slug($taskRow['title'])],
                    [
                        'created_by' => $admin->id,
                        'assigned_to' => $assignee->id,
                        'title' => $taskRow['title'],
                        'description' => "Demo task for {$project->name}. Use this item to showcase status, priority, assignment, due dates, comments, and activity.",
                        'status' => $taskRow['status'],
                        'priority' => $taskRow['priority'],
                        'due_date' => $taskRow['due_date']->toDateString(),
                        'completed_at' => $taskRow['status'] === 'completed' ? $taskRow['due_date']->copy()->addHours(3) : null,
                    ]
                );

                $task->labels()->sync($labels->only($taskRow['labels'])->pluck('id')->all());

                TaskComment::firstOrCreate(
                    ['task_id' => $task->id, 'user_id' => $assignee->id, 'comment' => 'I added the latest notes and will keep this moving.'],
                    []
                );

                ActivityLog::firstOrCreate(
                    ['project_id' => $project->id, 'task_id' => $task->id, 'action' => 'task_created'],
                    ['user_id' => $admin->id, 'description' => "Created task {$task->title}."]
                );

                if ($task->status === 'completed') {
                    ActivityLog::firstOrCreate(
                        ['project_id' => $project->id, 'task_id' => $task->id, 'action' => 'task_completed'],
                        ['user_id' => $assignee->id, 'description' => "Completed task {$task->title}."]
                    );
                }
            }
        }

        $sampleTask = Task::where('title', 'Create homepage wireframes')->first();

        if ($sampleTask) {
            Storage::disk('public')->put('task-attachments/demo-creative-brief.pdf', 'Demo creative brief for TaskFlow showcase.');

            TaskAttachment::updateOrCreate(
                ['task_id' => $sampleTask->id, 'file_path' => 'task-attachments/demo-creative-brief.pdf'],
                [
                    'user_id' => $admin->id,
                    'file_name' => 'demo-creative-brief.pdf',
                    'file_type' => 'application/pdf',
                    'file_size' => Storage::disk('public')->size('task-attachments/demo-creative-brief.pdf'),
                ]
            );
        }
    }
}
