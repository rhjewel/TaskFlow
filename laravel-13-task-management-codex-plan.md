# Laravel 13 Task Management Tool — Codex Build Plan

Use this markdown file as the main instruction document for Codex.

## Project Goal

Build a complete **Task Management Tool** using **Laravel 13**.

The application should allow authenticated users to create projects, create tasks under projects, assign tasks, update task status and priority, add comments, upload attachments, view dashboard statistics, and later manage teams, Kanban board, notifications, and reports.

## Important Rules for Codex

Follow these rules strictly:

1. Do not build everything in one messy file.
2. Follow Laravel 13 best practices.
3. Use clean controllers, models, migrations, form requests, routes, and Blade views.
4. Use authentication middleware for all dashboard/project/task pages.
5. Use Form Request classes for validation.
6. Use Eloquent relationships properly.
7. Use pagination for list pages.
8. Use search and filters where requested.
9. Use Tailwind CSS for UI if the starter kit already uses Tailwind.
10. Do not break existing Laravel auth files.
11. Keep code readable and beginner-friendly.
12. Add comments only where helpful.
13. Use route names properly.
14. Use Laravel storage for uploaded files.
15. Use policies or ownership checks so users cannot access other users’ private data.
16. After each major step, make sure the app still runs.

---

# Recommended Stack

Use:

```txt
Laravel 13
PHP 8.3+
MySQL
Blade
Tailwind CSS
Laravel Auth Starter Kit
Vanilla JavaScript or Alpine.js where needed
```

Do not use React or Vue unless explicitly requested later.

---

# Application Name

Use this name:

```txt
TaskFlow
```

---

# Core Features

## MVP Features

Build these first:

```txt
User authentication
Dashboard
Project CRUD
Task CRUD
Task status
Task priority
Task due date
Task assignment
Task search
Task filters
Task details page
Task comments
Task attachments
```

## Advanced Features

Build these after MVP:

```txt
Project team members
Activity logs
Kanban board
Deadline reminders
Notifications
Reports
Calendar view
Export CSV/PDF
```

---

# User Roles

Use these roles later when team management is added:

```txt
admin
project_manager
member
```

For MVP, the logged-in user owns their projects.

---

# Task Status Values

Use these status values:

```txt
pending
in_progress
completed
cancelled
```

Display labels:

```txt
Pending
In Progress
Completed
Cancelled
```

---

# Task Priority Values

Use these priority values:

```txt
low
medium
high
urgent
```

Display labels:

```txt
Low
Medium
High
Urgent
```

---

# Project Status Values

Use these project status values:

```txt
active
completed
archived
```

---

# Database Design

Create the following tables.

---

## 1. users table

Laravel auth already provides the users table.

Later, add optional fields:

```txt
avatar nullable
role default member
status default active
```

For MVP, default Laravel users table is okay.

---

## 2. projects table

Create migration:

```bash
php artisan make:model Project -m
```

Fields:

```txt
id
user_id foreign key users id cascade delete
name string
slug string unique
description text nullable
status string default active
start_date date nullable
end_date date nullable
timestamps
```

Relationships:

```txt
User has many Projects
Project belongs to User as owner
Project has many Tasks
Project belongs to many Users as members
```

---

## 3. project_user table

Create pivot table for project members.

Fields:

```txt
id
project_id foreign key projects id cascade delete
user_id foreign key users id cascade delete
role string default member
timestamps
```

Add unique constraint:

```txt
project_id + user_id unique
```

---

## 4. tasks table

Create migration:

```bash
php artisan make:model Task -m
```

Fields:

```txt
id
project_id foreign key projects id cascade delete
created_by foreign key users id cascade delete
assigned_to foreign key users id nullable null on delete
title string
slug string
description longText nullable
status string default pending
priority string default medium
due_date date nullable
completed_at timestamp nullable
timestamps
```

Recommended indexes:

```txt
project_id
created_by
assigned_to
status
priority
due_date
```

Relationships:

```txt
Task belongs to Project
Task belongs to Creator User
Task belongs to Assigned User
Task has many Comments
Task has many Attachments
Task belongs to many Labels
```

---

## 5. task_comments table

Create migration:

```bash
php artisan make:model TaskComment -m
```

Fields:

```txt
id
task_id foreign key tasks id cascade delete
user_id foreign key users id cascade delete
comment text
timestamps
```

---

## 6. task_attachments table

Create migration:

```bash
php artisan make:model TaskAttachment -m
```

Fields:

```txt
id
task_id foreign key tasks id cascade delete
user_id foreign key users id cascade delete
file_name string
file_path string
file_type string nullable
file_size unsignedBigInteger nullable
timestamps
```

---

## 7. task_labels table

Create migration:

```bash
php artisan make:model TaskLabel -m
```

Fields:

```txt
id
name string
color string nullable
timestamps
```

---

## 8. label_task table

Create pivot table for labels and tasks.

Fields:

```txt
id
task_id foreign key tasks id cascade delete
task_label_id foreign key task_labels id cascade delete
timestamps
```

Add unique constraint:

```txt
task_id + task_label_id unique
```

---

## 9. activity_logs table

Create migration:

```bash
php artisan make:model ActivityLog -m
```

Fields:

```txt
id
user_id foreign key users id nullable null on delete
project_id foreign key projects id nullable cascade delete
task_id foreign key tasks id nullable cascade delete
action string
description text nullable
timestamps
```

Example actions:

```txt
project_created
project_updated
project_deleted
task_created
task_updated
task_completed
comment_added
file_uploaded
member_added
```

---

# Model Requirements

Create these models:

```txt
Project
Task
TaskComment
TaskAttachment
TaskLabel
ActivityLog
```

---

## User model relationships

Add to `app/Models/User.php`:

```php
public function projects()
{
    return $this->hasMany(Project::class);
}

public function memberProjects()
{
    return $this->belongsToMany(Project::class)->withPivot('role')->withTimestamps();
}

public function createdTasks()
{
    return $this->hasMany(Task::class, 'created_by');
}

public function assignedTasks()
{
    return $this->hasMany(Task::class, 'assigned_to');
}

public function taskComments()
{
    return $this->hasMany(TaskComment::class);
}
```

Remember to import models at the top if needed.

---

## Project model relationships

In `app/Models/Project.php`:

```php
public function owner()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function tasks()
{
    return $this->hasMany(Task::class);
}

public function members()
{
    return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
}
```

Fillable fields:

```txt
user_id
name
slug
description
status
start_date
end_date
```

Casts:

```txt
start_date date
end_date date
```

---

## Task model relationships

In `app/Models/Task.php`:

```php
public function project()
{
    return $this->belongsTo(Project::class);
}

public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}

public function assignee()
{
    return $this->belongsTo(User::class, 'assigned_to');
}

public function comments()
{
    return $this->hasMany(TaskComment::class);
}

public function attachments()
{
    return $this->hasMany(TaskAttachment::class);
}

public function labels()
{
    return $this->belongsToMany(TaskLabel::class, 'label_task');
}
```

Fillable fields:

```txt
project_id
created_by
assigned_to
title
slug
description
status
priority
due_date
completed_at
```

Casts:

```txt
due_date date
completed_at datetime
```

---

# Controllers to Create

Create these controllers:

```bash
php artisan make:controller DashboardController
php artisan make:controller ProjectController --resource
php artisan make:controller TaskController --resource
php artisan make:controller TaskCommentController
php artisan make:controller TaskAttachmentController
php artisan make:controller ProjectMemberController
php artisan make:controller KanbanController
php artisan make:controller ReportController
```

For MVP, complete these first:

```txt
DashboardController
ProjectController
TaskController
TaskCommentController
TaskAttachmentController
```

---

# Form Requests to Create

Create:

```bash
php artisan make:request StoreProjectRequest
php artisan make:request UpdateProjectRequest
php artisan make:request StoreTaskRequest
php artisan make:request UpdateTaskRequest
php artisan make:request StoreTaskCommentRequest
php artisan make:request StoreTaskAttachmentRequest
```

---

# Validation Rules

## StoreProjectRequest

```php
return [
    'name' => ['required', 'string', 'max:255'],
    'description' => ['nullable', 'string'],
    'status' => ['required', 'in:active,completed,archived'],
    'start_date' => ['nullable', 'date'],
    'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
];
```

---

## StoreTaskRequest

```php
return [
    'project_id' => ['required', 'exists:projects,id'],
    'assigned_to' => ['nullable', 'exists:users,id'],
    'title' => ['required', 'string', 'max:255'],
    'description' => ['nullable', 'string'],
    'status' => ['required', 'in:pending,in_progress,completed,cancelled'],
    'priority' => ['required', 'in:low,medium,high,urgent'],
    'due_date' => ['nullable', 'date'],
];
```

---

## StoreTaskCommentRequest

```php
return [
    'comment' => ['required', 'string', 'max:5000'],
];
```

---

## StoreTaskAttachmentRequest

```php
return [
    'attachment' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx,zip', 'max:10240'],
];
```

---

# Route Plan

Add these routes in `routes/web.php`.

```php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskAttachmentController;
use App\Http\Controllers\KanbanController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('projects', ProjectController::class);
    Route::resource('tasks', TaskController::class);

    Route::post('/tasks/{task}/comments', [TaskCommentController::class, 'store'])
        ->name('tasks.comments.store');

    Route::delete('/comments/{comment}', [TaskCommentController::class, 'destroy'])
        ->name('comments.destroy');

    Route::post('/tasks/{task}/attachments', [TaskAttachmentController::class, 'store'])
        ->name('tasks.attachments.store');

    Route::delete('/attachments/{attachment}', [TaskAttachmentController::class, 'destroy'])
        ->name('attachments.destroy');

    Route::get('/kanban', [KanbanController::class, 'index'])->name('kanban.index');
    Route::patch('/kanban/tasks/{task}/status', [KanbanController::class, 'updateStatus'])->name('kanban.tasks.status');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
```

---

# Authorization / Ownership Rules

Very important.

A logged-in user should only access:

```txt
Projects they own
Projects where they are a member
Tasks inside their accessible projects
Comments/attachments inside their accessible tasks
```

For MVP, at least check ownership:

```php
if ($project->user_id !== auth()->id()) {
    abort(403);
}
```

Later, improve this using Laravel Policies.

Create policies later:

```bash
php artisan make:policy ProjectPolicy --model=Project
php artisan make:policy TaskPolicy --model=Task
```

---

# Dashboard Requirements

Create `DashboardController` as invokable controller.

Dashboard should show:

```txt
Total Projects
Total Tasks
Pending Tasks
In Progress Tasks
Completed Tasks
Overdue Tasks
Today’s Due Tasks
Recent Tasks
Upcoming Deadlines
```

Dashboard query should use authenticated user data only.

Example logic:

```php
$user = auth()->user();

$projectIds = $user->projects()->pluck('id');

$totalProjects = $user->projects()->count();
$totalTasks = Task::whereIn('project_id', $projectIds)->count();
$pendingTasks = Task::whereIn('project_id', $projectIds)->where('status', 'pending')->count();
$completedTasks = Task::whereIn('project_id', $projectIds)->where('status', 'completed')->count();
$overdueTasks = Task::whereIn('project_id', $projectIds)
    ->whereDate('due_date', '<', now())
    ->whereNot('status', 'completed')
    ->count();
```

---

# Project CRUD Requirements

## Project index page

Route:

```txt
GET /projects
```

Show:

```txt
Project name
Description short text
Status badge
Total tasks
Completed tasks
Progress percentage
Start date
End date
Actions
```

Actions:

```txt
View
Edit
Delete
```

Add search by project name:

```txt
?search=keyword
```

Use pagination.

---

## Project create page

Route:

```txt
GET /projects/create
```

Fields:

```txt
Name
Description
Status
Start Date
End Date
```

---

## Project store

Route:

```txt
POST /projects
```

On store:

```txt
Set user_id = auth user id
Generate unique slug from name
Validate data
Save project
Redirect to project show page
Show success message
```

---

## Project show page

Route:

```txt
GET /projects/{project}
```

Show:

```txt
Project details
Progress bar
Task list of this project
Members section placeholder
Recent activity placeholder
Create task button
```

---

## Project edit/update/delete

Use normal Laravel resource methods.

Before edit/update/delete, check ownership.

---

# Task CRUD Requirements

## Task index page

Route:

```txt
GET /tasks
```

Show all tasks from projects accessible by current user.

Columns:

```txt
Task title
Project
Assigned to
Priority
Status
Due date
Actions
```

Filters:

```txt
Search by title
Filter by project
Filter by status
Filter by priority
Filter by assigned user
Filter by due date
```

Query params:

```txt
?search=abc
?project_id=1
?status=pending
?priority=high
?assigned_to=2
?due_date=2026-05-23
```

Use pagination.

---

## Task create page

Fields:

```txt
Project
Assigned To
Title
Description
Status
Priority
Due Date
```

Project dropdown should only show projects of logged-in user.

Assigned user dropdown should show:

```txt
Current user
Project members if team feature exists
```

For MVP, use all users or current user only. Prefer current user only if team management is not ready.

---

## Task store

On store:

```txt
Validate request
Confirm current user owns/accesses selected project
Set created_by = auth user id
Generate slug from title
If status is completed, set completed_at
Save task
Redirect to task show page
Show success message
```

---

## Task show page

Show:

```txt
Task title
Project name
Description
Status badge
Priority badge
Due date
Creator
Assignee
Comments
Attachments
Add comment form
Upload attachment form
```

---

## Task update

On update:

```txt
Validate request
Check task project ownership/access
Update task
If status changed to completed, set completed_at = now()
If status changed away from completed, set completed_at = null
Redirect back with success message
```

---

# Task Comments Requirements

On task details page, show comment list.

Each comment should show:

```txt
Author name
Comment text
Created time
Delete button if user owns the comment or owns the project
```

Controller methods:

```txt
store
destroy
```

For MVP, edit comment is optional.

---

# Task Attachments Requirements

Use Laravel public storage disk.

Before testing upload, run:

```bash
php artisan storage:link
```

Upload folder:

```txt
storage/app/public/task-attachments
```

Allowed file types:

```txt
jpg
jpeg
png
pdf
doc
docx
zip
```

Maximum size:

```txt
10MB
```

On upload, save:

```txt
Original file name
Stored file path
Mime type
File size
User id
Task id
```

On task details page, show:

```txt
File name
File type
File size
Download link
Delete button
```

When deleting attachment:

```txt
Delete database record
Delete physical file from storage
```

---

# Activity Log Requirements

Create helper function, service class, or simple reusable private method to log activities.

Log these actions:

```txt
Project created
Project updated
Project deleted
Task created
Task updated
Task completed
Comment added
Attachment uploaded
Attachment deleted
```

Each log should save:

```txt
user_id
project_id
task_id
action
description
```

Show latest activity logs on:

```txt
Dashboard
Project show page
Task show page
```

Activity log can be built after comments and attachments.

---

# Blade View Structure

Create this view structure:

```txt
resources/views/
 ├── layouts/
 │   └── app.blade.php
 │
 ├── dashboard.blade.php
 │
 ├── projects/
 │   ├── index.blade.php
 │   ├── create.blade.php
 │   ├── show.blade.php
 │   ├── edit.blade.php
 │   └── partials/
 │       └── form.blade.php
 │
 ├── tasks/
 │   ├── index.blade.php
 │   ├── create.blade.php
 │   ├── show.blade.php
 │   ├── edit.blade.php
 │   └── partials/
 │       └── form.blade.php
 │
 ├── kanban/
 │   └── index.blade.php
 │
 └── reports/
     └── index.blade.php
```

---

# UI Layout Requirements

Use a clean admin dashboard design.

Layout should include:

```txt
Left sidebar
Top header
Main content section
Dashboard cards
Tables
Forms
Badges
Buttons
Alerts
Pagination
```

Sidebar links:

```txt
Dashboard
Projects
Tasks
Kanban
Reports
Settings
Logout
```

---

# Badge UI Requirements

## Status badges

Use different styles for:

```txt
pending
in_progress
completed
cancelled
```

Example Tailwind classes:

```txt
pending: bg-gray-100 text-gray-700
in_progress: bg-blue-100 text-blue-700
completed: bg-green-100 text-green-700
cancelled: bg-red-100 text-red-700
```

## Priority badges

Use different styles for:

```txt
low
medium
high
urgent
```

Example Tailwind classes:

```txt
low: bg-gray-100 text-gray-700
medium: bg-blue-100 text-blue-700
high: bg-orange-100 text-orange-700
urgent: bg-red-100 text-red-700
```

---

# Reusable Blade Components

If possible, create reusable components:

```txt
<x-status-badge :status="$task->status" />
<x-priority-badge :priority="$task->priority" />
<x-alert />
<x-dashboard-card />
```

If components take too much time, simple partials are acceptable.

---

# Search and Filter Requirements

## Project search

On projects index:

```php
$projects = Project::query()
    ->where('user_id', auth()->id())
    ->when(request('search'), function ($query) {
        $query->where('name', 'like', '%' . request('search') . '%');
    })
    ->latest()
    ->paginate(10)
    ->withQueryString();
```

---

## Task filters

On tasks index:

```php
$tasks = Task::query()
    ->with(['project', 'assignee'])
    ->whereIn('project_id', $projectIds)
    ->when(request('search'), function ($query) {
        $query->where('title', 'like', '%' . request('search') . '%');
    })
    ->when(request('project_id'), function ($query) {
        $query->where('project_id', request('project_id'));
    })
    ->when(request('status'), function ($query) {
        $query->where('status', request('status'));
    })
    ->when(request('priority'), function ($query) {
        $query->where('priority', request('priority'));
    })
    ->when(request('assigned_to'), function ($query) {
        $query->where('assigned_to', request('assigned_to'));
    })
    ->when(request('due_date'), function ($query) {
        $query->whereDate('due_date', request('due_date'));
    })
    ->latest()
    ->paginate(10)
    ->withQueryString();
```

---

# Kanban Board Requirements

Build after MVP.

Route:

```txt
GET /kanban
```

Columns:

```txt
Pending
In Progress
Completed
Cancelled
```

Task card should show:

```txt
Task title
Project name
Priority
Assignee
Due date
```

Add AJAX status update route:

```txt
PATCH /kanban/tasks/{task}/status
```

Request body:

```json
{
  "status": "in_progress"
}
```

Validation:

```php
'status' => ['required', 'in:pending,in_progress,completed,cancelled']
```

Use simple JavaScript first. Later, SortableJS can be added.

---

# Reports Page Requirements

Build after Kanban.

Show:

```txt
Total projects
Total tasks
Tasks by status
Tasks by priority
Completed tasks this month
Overdue tasks
Project progress table
```

Optional later:

```txt
Chart.js charts
CSV export
PDF export
```

---

# Notification Requirements

Build after reports.

Notification types:

```txt
Task assigned
Task deadline reminder
Task comment added
Task completed
```

Use Laravel notification system.

For deadline reminders, use scheduler command later.

---

# Development Order

Follow this exact order.

---

## Step 1 — Fresh Laravel Setup

Run:

```bash
composer create-project laravel/laravel taskflow
cd taskflow
```

Set `.env` database.

Run:

```bash
php artisan migrate
```

---

## Step 2 — Authentication

Install Laravel official auth starter kit suitable for Blade/Tailwind.

After installing auth, confirm these work:

```txt
Register
Login
Logout
Dashboard protected by auth
```

---

## Step 3 — Create Models and Migrations

Create:

```bash
php artisan make:model Project -m
php artisan make:model Task -m
php artisan make:model TaskComment -m
php artisan make:model TaskAttachment -m
php artisan make:model TaskLabel -m
php artisan make:model ActivityLog -m
```

Also create pivot migrations manually for:

```txt
project_user
label_task
```

Then run:

```bash
php artisan migrate
```

---

## Step 4 — Add Model Relationships

Update:

```txt
User.php
Project.php
Task.php
TaskComment.php
TaskAttachment.php
TaskLabel.php
ActivityLog.php
```

Add fillable and casts.

---

## Step 5 — Create Controllers and Requests

Run:

```bash
php artisan make:controller DashboardController
php artisan make:controller ProjectController --resource
php artisan make:controller TaskController --resource
php artisan make:controller TaskCommentController
php artisan make:controller TaskAttachmentController

php artisan make:request StoreProjectRequest
php artisan make:request UpdateProjectRequest
php artisan make:request StoreTaskRequest
php artisan make:request UpdateTaskRequest
php artisan make:request StoreTaskCommentRequest
php artisan make:request StoreTaskAttachmentRequest
```

---

## Step 6 — Add Routes

Update `routes/web.php` using the route plan above.

Make sure all protected routes are inside:

```php
Route::middleware(['auth'])->group(function () {
    // routes here
});
```

---

## Step 7 — Build Layout

Create/update dashboard layout.

Required layout parts:

```txt
Sidebar
Topbar
Content wrapper
Flash message area
Logout form
```

Use this layout for all authenticated pages.

---

## Step 8 — Build Dashboard

Create dashboard stats and recent tasks.

Make sure stats only show current user’s data.

---

## Step 9 — Build Project CRUD

Complete:

```txt
Project index
Project create
Project store
Project show
Project edit
Project update
Project destroy
```

Add:

```txt
Validation
Ownership check
Search
Pagination
Success messages
Delete confirmation
```

---

## Step 10 — Build Task CRUD

Complete:

```txt
Task index
Task create
Task store
Task show
Task edit
Task update
Task destroy
```

Add:

```txt
Validation
Project access check
Filters
Pagination
Status badge
Priority badge
Due date display
Completed timestamp logic
```

---

## Step 11 — Build Comments

Add comments to task show page.

Complete:

```txt
Add comment
Delete comment
Show comment author
Show comment created time
```

---

## Step 12 — Build Attachments

Add attachment upload to task show page.

Complete:

```txt
Upload file
Validate file
Store file
Show attachment list
Download file
Delete file
Delete storage file when record deleted
```

Run:

```bash
php artisan storage:link
```

---

## Step 13 — Build Activity Logs

Add activity logs for main actions.

Show recent logs on dashboard and project/task details pages.

---

## Step 14 — Build Kanban Board

Create Kanban page with grouped task columns.

Add status update route.

Use simple JavaScript first.

---

## Step 15 — Build Reports

Create reports page with task/project statistics.

---

## Step 16 — Final Polish

Improve:

```txt
Empty states
Error messages
Form old values
Responsive UI
Delete confirmations
Breadcrumbs
Page titles
Table spacing
Mobile sidebar
```

---

# Testing Checklist

After building, test these manually.

## Auth

```txt
[ ] User can register
[ ] User can login
[ ] User can logout
[ ] Guest cannot access dashboard
```

## Projects

```txt
[ ] User can create project
[ ] User can edit own project
[ ] User can delete own project
[ ] User can view own project
[ ] User cannot view another user’s project
[ ] Search works
[ ] Pagination works
```

## Tasks

```txt
[ ] User can create task under own project
[ ] User can edit task
[ ] User can delete task
[ ] User can update status
[ ] User can update priority
[ ] User can assign task
[ ] Task filters work
[ ] Task search works
[ ] Completed task sets completed_at
[ ] Non-completed task clears completed_at
```

## Comments

```txt
[ ] User can add comment
[ ] User can delete own comment
[ ] Comment author shows correctly
[ ] Comment time shows correctly
```

## Attachments

```txt
[ ] User can upload valid file
[ ] Invalid file is rejected
[ ] File over 10MB is rejected
[ ] File appears in task details
[ ] File download works
[ ] File delete works
[ ] Physical file is removed from storage
```

## Dashboard

```txt
[ ] Total projects count correct
[ ] Total tasks count correct
[ ] Pending count correct
[ ] Completed count correct
[ ] Overdue count correct
[ ] Recent tasks show correctly
```

## Security

```txt
[ ] User cannot access another user’s project
[ ] User cannot access another user’s task
[ ] User cannot delete another user’s attachment
[ ] User cannot delete another user’s comment unless project owner
```

---

# Suggested Codex Prompts

Use these prompts one by one if needed.

---

## Prompt 1 — Migrations

```txt
Using the attached markdown plan, create all required migrations for the Laravel 13 TaskFlow task management tool. Include projects, project_user, tasks, task_comments, task_attachments, task_labels, label_task, and activity_logs. Use proper foreign keys, cascade delete, nullable fields, indexes, timestamps, and unique constraints where needed.
```

---

## Prompt 2 — Models

```txt
Using the attached markdown plan, create/update all Eloquent models for TaskFlow. Add fillable properties, casts, and relationships in User, Project, Task, TaskComment, TaskAttachment, TaskLabel, and ActivityLog.
```

---

## Prompt 3 — Controllers and Requests

```txt
Using the attached markdown plan, create the required controllers and Form Request classes. Implement DashboardController, ProjectController, TaskController, TaskCommentController, and TaskAttachmentController. Use validation, ownership checks, pagination, filters, and success messages.
```

---

## Prompt 4 — Routes

```txt
Using the attached markdown plan, update routes/web.php with authenticated routes for dashboard, projects, tasks, comments, attachments, Kanban, and reports. Use route names and Laravel resource routes where appropriate.
```

---

## Prompt 5 — Blade UI

```txt
Using the attached markdown plan, create the Blade UI for TaskFlow. Build a clean Tailwind admin layout with sidebar, topbar, dashboard cards, project pages, task pages, forms, tables, badges, alerts, and pagination.
```

---

## Prompt 6 — Comments and Attachments

```txt
Using the attached markdown plan, add task comments and task attachments to the task details page. Include upload validation, storage, download link, delete button, and proper authorization checks.
```

---

## Prompt 7 — Kanban

```txt
Using the attached markdown plan, build the Kanban board page. Group tasks by status and add an AJAX route to update task status. Keep it simple with Blade and JavaScript first.
```

---

## Prompt 8 — Final Review

```txt
Review the Laravel 13 TaskFlow project against the attached markdown plan. Fix missing relationships, route names, validation, ownership checks, UI issues, and any errors. Do not rewrite working parts unnecessarily.
```

---

# Final Acceptance Criteria

The project is complete when:

```txt
[ ] User authentication works
[ ] Dashboard works
[ ] Project CRUD works
[ ] Task CRUD works
[ ] Task filters work
[ ] Comments work
[ ] Attachments work
[ ] Authorization checks work
[ ] UI is clean and responsive
[ ] No migration error
[ ] No route error
[ ] No controller method missing error
[ ] No mass assignment error
[ ] No relationship error
```

---

# Important Final Instruction for Codex

Build this project step by step. Do not skip the MVP. Start with database and models, then routes/controllers, then Blade UI, then comments and attachments, then advanced features.

If any existing Laravel starter kit files are present, do not delete them. Extend the existing structure safely.
