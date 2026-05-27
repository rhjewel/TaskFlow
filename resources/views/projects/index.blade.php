<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-semibold text-gray-900">Projects</h1>
            <a href="{{ route('projects.create') }}" class="inline-flex rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">New Project</a>
        </div>
    </x-slot>

    <form method="GET" class="mb-6 flex gap-3">
        <input name="search" value="{{ request('search') }}" placeholder="Search projects" class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-950 focus:ring-gray-950">
        <button class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Search</button>
    </form>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Project</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Progress</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Dates</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($projects as $project)
                    <tr>
                        <td class="px-4 py-4">
                            <p class="font-semibold text-gray-950">{{ $project->name }}</p>
                            <p class="mt-1 max-w-xl truncate text-sm text-gray-500">{{ $project->description ?: 'No description yet.' }}</p>
                        </td>
                        <td class="px-4 py-4"><x-status-badge :status="$project->status" /></td>
                        <td class="px-4 py-4">
                            <div class="h-2 w-32 rounded-full bg-gray-100"><div class="h-2 rounded-full bg-green-500" style="width: {{ $project->progress() }}%"></div></div>
                            <p class="mt-1 text-xs text-gray-500">{{ $project->completed_tasks_count }}/{{ $project->tasks_count }} tasks</p>
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-600">{{ $project->start_date?->format('M d, Y') ?? 'No start' }} - {{ $project->end_date?->format('M d, Y') ?? 'No end' }}</td>
                        <td class="px-4 py-4 text-right text-sm font-medium">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('projects.show', $project) }}" class="text-gray-700 hover:text-gray-950">View</a>
                                <a href="{{ route('projects.edit', $project) }}" class="text-blue-700 hover:text-blue-900">Edit</a>
                                <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project and its tasks?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-700 hover:text-red-900">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500">No projects found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $projects->links() }}</div>
</x-app-layout>
