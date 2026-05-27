<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-semibold text-gray-900">Kanban</h1></x-slot>

    <div class="grid gap-4 xl:grid-cols-4">
        @foreach ($statuses as $status => $label)
            <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <h2 class="font-semibold text-gray-950">{{ $label }}</h2>
                <div class="mt-4 min-h-40 space-y-3" data-kanban-column data-status="{{ $status }}">
                    @forelse ($tasksByStatus->get($status, collect()) as $task)
                        <article draggable="true" data-task-id="{{ $task->id }}" class="cursor-move rounded-md border border-gray-200 bg-gray-50 p-4">
                            <p class="font-medium text-gray-950">{{ $task->title }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ $task->project->name }}</p>
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <x-priority-badge :priority="$task->priority" />
                                <span class="text-xs text-gray-500">{{ $task->assignee?->name ?? 'Unassigned' }}</span>
                                <span class="text-xs text-gray-500">{{ $task->due_date?->format('M d') ?? 'No due date' }}</span>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-md border border-dashed border-gray-200 p-4 text-sm text-gray-500">No tasks.</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>

    <script>
        document.querySelectorAll('[draggable="true"]').forEach((card) => {
            card.addEventListener('dragstart', (event) => {
                event.dataTransfer.setData('text/plain', card.dataset.taskId);
            });
        });

        document.querySelectorAll('[data-kanban-column]').forEach((column) => {
            column.addEventListener('dragover', (event) => event.preventDefault());
            column.addEventListener('drop', async (event) => {
                event.preventDefault();
                const taskId = event.dataTransfer.getData('text/plain');
                const status = column.dataset.status;

                const response = await fetch(`/kanban/tasks/${taskId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ status }),
                });

                if (response.ok) {
                    window.location.reload();
                }
            });
        });
    </script>
</x-app-layout>
