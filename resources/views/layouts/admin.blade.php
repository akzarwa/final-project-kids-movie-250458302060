<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Watch!t Kids — Admin</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Alpine cloak --}}
    <style>[x-cloak] { display: none !important; }</style>
</head>

<body class="min-h-screen bg-gradient-to-b from-sky-200 to-sky-100 font-sans">

    {{-- NAVBAR --}}
    <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        {{-- LEFT BRAND --}}
        <div class="flex items-center gap-4">
            <div class="text-5xl">🐣</div>
            <div>
                <h1 class="text-2xl font-extrabold text-blue-900">
                    Watch!t Kids — Admin
                </h1>
                <p class="text-sm text-blue-700">
                    Admin panel — manage content
                </p>
            </div>
        </div>

        {{-- RIGHT PROFILE --}}
        <div x-data="{ open: false }" class="relative">

            {{-- PROFILE BUTTON --}}
            <button
                @click="open = !open"
                class="flex items-center gap-3 px-3 py-2 bg-white rounded-full
                       border shadow hover:bg-yellow-100 transition"
            >
                <div class="w-9 h-9 rounded-full bg-yellow-200 flex items-center justify-center text-xl">
                    🐥
                </div>

                <div class="hidden sm:block text-left">
                    <div class="text-sm font-bold text-blue-900">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="text-xs text-gray-600">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <span class="text-sm">▾</span>
            </button>

            {{-- PROFILE POPUP --}}
            <div
                x-cloak
                x-show="open"
                @click.outside="open = false"
                x-transition
                class="absolute right-0 mt-3 w-72 bg-white rounded-2xl shadow-xl p-4 z-50"
            >
                {{-- STOP event biar Livewire bisa diklik --}}
                <div @click.stop>
                    <livewire:admin.profile-popup />
                </div>
            </div>

        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="max-w-7xl mx-auto px-6 py-6">
        {{ $slot }}
    </main>

    {{-- TOAST --}}
    <x-toast />

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Livewire --}}
    @livewireScripts

    {{-- Page specific scripts --}}
    @stack('scripts')

</body>
</html>
