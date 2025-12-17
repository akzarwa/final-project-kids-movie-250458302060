<div>
    {{-- HEADER --}}
    <div class="flex items-center gap-3 mb-3">
        <div class="w-12 h-12 rounded-full bg-yellow-200 flex items-center justify-center text-2xl">
            🐣
        </div>

        <div>
            <div class="font-bold text-blue-900">{{ $user->name }}</div>
            <div class="text-xs text-gray-500">Administrator</div>
            <div class="text-xs text-gray-400">{{ $user->email }}</div>
        </div>
    </div>

    <hr class="my-3">

    {{-- OVERVIEW --}}
    <div class="text-sm space-y-1 text-gray-700">
        <div class="flex justify-between">
            <span>🎬 Movies added</span>
            <span class="font-semibold">{{ $moviesCount }}</span>
        </div>

        <div class="flex justify-between">
            <span>🏷 Genres</span>
            <span class="font-semibold">{{ $genresCount }}</span>
        </div>

        <div class="flex justify-between">
            <span>🕒 Last login</span>
            <span class="font-semibold">{{ $lastLogin }}</span>
        </div>
    </div>

    <hr class="my-3">

    {{-- LOGOUT --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button
            type="submit"
            class="w-full text-left px-3 py-2 rounded-lg
                   hover:bg-red-100 text-red-600 font-semibold">
            🚪 Logout
        </button>
    </form>
</div>
