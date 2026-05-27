<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">{{ $task->title }}</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $task->project->name }}</p>
            </div>
            <a href="{{ route('tasks.edit', $task) }}" class="inline-flex rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">Edit Task</a>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="flex flex-wrap gap-3">
                <x-status-badge :status="$task->status" />
                <x-priority-badge :priority="$task->priority" />
            </div>
            <p class="mt-5 whitespace-pre-line text-sm leading-6 text-gray-700">{{ $task->description ?: 'No description yet.' }}</p>
        </section>

        <aside class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-950">Details</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Due date</dt><dd class="font-medium text-gray-800">{{ $task->due_date?->format('M d, Y') ?? 'No due date' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Creator</dt><dd class="font-medium text-gray-800">{{ $task->creator->name }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Assignee</dt><dd class="font-medium text-gray-800">{{ $task->assignee?->name ?? 'Unassigned' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Completed</dt><dd class="font-medium text-gray-800">{{ $task->completed_at?->format('M d, Y g:i A') ?? 'Not completed' }}</dd></div>
            </dl>
        </aside>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-950">Comments</h2>
            <form method="POST" action="{{ route('tasks.comments.store', $task) }}" class="mt-4">
                @csrf
                <textarea name="comment" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-950 focus:ring-gray-950" placeholder="Add a comment">{{ old('comment') }}</textarea>
                <button class="mt-3 rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">Add Comment</button>
            </form>
            <div class="mt-6 space-y-4">
                @forelse ($task->comments as $comment)
                    <div class="rounded-md border border-gray-100 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-semibold text-gray-950">{{ $comment->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                        </div>
                        <p class="mt-2 whitespace-pre-line text-sm text-gray-700">{{ $comment->comment }}</p>
                        @if ($comment->user_id === auth()->id() || $task->project->user_id === auth()->id())
                            <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="mt-3" onsubmit="return confirm('Delete this comment?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm font-medium text-red-700 hover:text-red-900">Delete</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No comments yet.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-950">Attachments</h2>
            <form method="POST" action="{{ route('tasks.attachments.store', $task) }}" enctype="multipart/form-data" class="mt-4">
                @csrf
                <input type="file" name="attachment" class="block w-full rounded-md border border-gray-300 text-sm file:mr-4 file:border-0 file:bg-gray-950 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
                <button class="mt-3 rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">Upload</button>
            </form>
            <div class="mt-6 space-y-3">
                @forelse ($task->attachments as $attachment)
                    <div class="rounded-md border border-gray-100 p-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" class="font-medium text-gray-950 hover:underline">{{ $attachment->file_name }}</a>
                                <p class="mt-1 text-xs text-gray-500">{{ $attachment->file_type ?? 'file' }} &middot; {{ number_format(($attachment->file_size ?? 0) / 1024, 1) }} KB</p>
                            </div>
                            <form method="POST" action="{{ route('attachments.destroy', $attachment) }}" onsubmit="return confirm('Delete this attachment?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm font-medium text-red-700 hover:text-red-900">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No attachments yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-950">Activity</h2>
        <div class="mt-4 space-y-3">
            @forelse ($task->activityLogs as $log)
                <p class="text-sm text-gray-600">{{ $log->description }} <span class="text-gray-400">{{ $log->created_at->diffForHumans() }}</span></p>
            @empty
                <p class="text-sm text-gray-500">No activity yet.</p>
            @endforelse
        </div>
    </section>
</x-app-layout>
