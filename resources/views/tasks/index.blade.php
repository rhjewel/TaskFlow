<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-semibold text-gray-900">Tasks</h1>
            <a href="{{ route('tasks.create') }}" class="inline-flex rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">New Task</a>
        </div>
    </x-slot>

    <form method="GET" class="mb-6 grid gap-3 rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:grid-cols-3 xl:grid-cols-6">
        <input name="search" value="{{ request('search') }}" placeholder="Search title" class="rounded-md border-gray-300 shadow-sm focus:border-gray-950 focus:ring-gray-950">
        <select name="project_id" class="rounded-md border-gray-300 shadow-sm focus:border-gray-950 focus:ring-gray-950">
            <option value="">All projects</option>
            @foreach ($projects as $project)
                <option value="{{ $project->id }}" @selected((int) request('project_id') === $project->id)>{{ $project->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-md border-gray-300 shadow-sm focus:border-gray-950 focus:ring-gray-950">
            <option value="">All statuses</option>
            @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="priority" class="rounded-md border-gray-300 shadow-sm focus:border-gray-950 focus:ring-gray-950">
            <option value="">All priorities</option>
            @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $value => $label)
                <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="due_date" value="{{ request('due_date') }}" class="rounded-md border-gray-300 shadow-sm focus:border-gray-950 focus:ring-gray-950">
        <button class="rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">Filter</button>
    </form>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Task</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Project</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Assigned</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Priority</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Due</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($tasks as $task)
                    <tr>
                        <td class="px-4 py-4 font-medium text-gray-950">{{ $task->title }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600">{{ $task->project->name }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600">{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                        <td class="px-4 py-4"><x-priority-badge :priority="$task->priority" /></td>
                        <td class="px-4 py-4"><x-status-badge :status="$task->status" /></td>
                        <td class="px-4 py-4 text-sm text-gray-600">{{ $task->due_date?->format('M d, Y') ?? 'No date' }}</td>
                        <td class="px-4 py-4 text-right text-sm font-medium">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('tasks.show', $task) }}" class="text-gray-700 hover:text-gray-950">View</a>
                                <a href="{{ route('tasks.edit', $task) }}" class="text-blue-700 hover:text-blue-900">Edit</a>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-700 hover:text-red-900">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-sm text-gray-500">No tasks found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $tasks->links() }}</div>
</x-app-layout>
