<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Followupsys') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 text-gray-900 antialiased">
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-5xl mx-auto px-4 py-3 flex justify-between items-center">
                <a href="{{ route('dashboard') }}" class="font-semibold">Followupsys</a>

                <div class="space-x-3 text-sm">
                    @auth
                        <span>{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:underline">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:underline">Login</a>
                        <a href="{{ route('register') }}" class="hover:underline">Register</a>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="max-w-5xl mx-auto px-4 py-8">
            @if (session('status'))
                <div class="mb-4 rounded bg-green-100 border border-green-300 px-4 py-2 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
