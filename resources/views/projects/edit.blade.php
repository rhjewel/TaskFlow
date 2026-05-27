<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-semibold text-gray-900">Edit Project</h1></x-slot>

    <form method="POST" action="{{ route('projects.update', $project) }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('projects.partials.form', ['button' => 'Update Project'])
    </form>
</x-app-layout>
