<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-semibold text-gray-900">Create Task</h1></x-slot>

    <form method="POST" action="{{ route('tasks.store') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @include('tasks.partials.form', ['button' => 'Create Task'])
    </form>
</x-app-layout>
