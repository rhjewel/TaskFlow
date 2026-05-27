<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TaskFlow') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 text-gray-900">
        <div class="min-h-screen lg:flex">
            <aside class="bg-gray-950 text-white lg:fixed lg:inset-y-0 lg:left-0 lg:w-64">
                <div class="flex h-16 items-center justify-between border-b border-white/10 px-6">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold">TaskFlow</a>
                </div>

                <nav class="space-y-1 px-4 py-5">
                    @php
                        $links = [
                            ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard'],
                            ['label' => 'Projects', 'route' => 'projects.index', 'active' => 'projects.*'],
                            ['label' => 'Tasks', 'route' => 'tasks.index', 'active' => 'tasks.*'],
                            ['label' => 'Kanban', 'route' => 'kanban.index', 'active' => 'kanban.*'],
                            ['label' => 'Reports', 'route' => 'reports.index', 'active' => 'reports.*'],
                            ['label' => 'Settings', 'route' => 'profile.edit', 'active' => 'profile.*'],
                        ];
                    @endphp

                    @foreach ($links as $link)
                        <a href="{{ route($link['route']) }}" class="block rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs($link['active']) ? 'bg-white text-gray-950' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach

                    <form method="POST" action="{{ route('logout') }}" class="pt-3">
                        @csrf
                        <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-gray-300 hover:bg-white/10 hover:text-white">
                            Logout
                        </button>
                    </form>
                </nav>
            </aside>

            <div class="min-h-screen flex-1 lg:pl-64">
                <header class="border-b border-gray-200 bg-white">
                    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-5 sm:px-6 lg:px-8">
                        <div>
                            @isset($header)
                                {{ $header }}
                            @else
                                <h1 class="text-2xl font-semibold text-gray-900">TaskFlow</h1>
                            @endisset
                        </div>
                        <div class="text-sm text-gray-600">{{ auth()->user()->name ?? '' }}</div>
                    </div>
                </header>

                <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                    <x-alert />
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
