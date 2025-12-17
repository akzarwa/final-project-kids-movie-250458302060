<div>

    <h2 class="text-xl font-extrabold text-red-600 mb-3">
        🗑 Delete Movie
    </h2>

    <p class="text-gray-700 text-sm mb-5">
        Are you sure you want to delete this movie?
        <br>
        <span class="text-red-500 font-semibold">
            This action cannot be undone.
        </span>
    </p>

    {{-- MOVIE INFO --}}
    @if ($movie)
        <div class="flex items-center gap-3 p-3 bg-red-50 rounded-xl mb-4">
            <img
                src="{{ $movie->thumbnail }}"
                class="w-16 h-10 object-cover rounded-md"
            >
            <div>
                <div class="font-bold text-blue-900">
                    {{ $movie->title }}
                </div>
                <div class="text-xs text-gray-500">
                    {{ $movie->year }} • {{ strtoupper($movie->type) }}
                </div>
            </div>
        </div>
    @endif

    {{-- ACTIONS --}}
    <div class="flex justify-end gap-3 mt-4">

        <button
            type="button"
            wire:click="$dispatch('cancelDelete')"
            class="px-4 py-2 bg-gray-200 rounded-full font-semibold"
        >
            Cancel
        </button>

        <button
            wire:click="delete"
            class="px-4 py-2 bg-red-600 text-white rounded-full font-bold hover:bg-red-700"
        >
            Yes, Delete
        </button>

    </div>

</div>
