<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-semibold text-gray-900">Create Project</h1></x-slot>

    <form method="POST" action="{{ route('projects.store') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @include('projects.partials.form', ['button' => 'Create Project'])
    </form>
</x-app-layout>
