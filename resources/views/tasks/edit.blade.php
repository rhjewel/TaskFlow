<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-semibold text-gray-900">Edit Task</h1></x-slot>

    <form method="POST" action="{{ route('tasks.update', $task) }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('tasks.partials.form', ['button' => 'Update Task'])
    </form>
</x-app-layout>
