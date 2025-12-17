<div class="bg-white rounded-2xl shadow-md p-5">

    {{-- ================= HEADER ================= --}}
    <div class="flex items-center justify-between gap-4 mb-5">

        <h3 class="text-lg font-bold text-blue-900">
            Manage Movies
        </h3>

        <div class="flex items-center gap-3">

            {{-- SEARCH --}}
            <input
                type="text"
                wire:model.live="search"
                placeholder="🔍 Search movies..."
                class="px-4 py-2 border rounded-full text-sm w-56
                    focus:ring-2 focus:ring-yellow-200"/>

            {{-- FILTER GENRE --}}
            <div class="relative">
                <button
                    type="button"
                    class="px-4 py-2 border rounded-full text-sm bg-white
                        focus:ring-2 focus:ring-yellow-200"
                    onclick="this.nextElementSibling.classList.toggle('hidden')">
                    🎨 Filter Genres
                </button>

                <div class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg p-3 z-20 hidden">
                    <p class="text-xs font-semibold text-gray-500 mb-2">
                        Select genres
                    </p>

                    <div class="space-y-1 max-h-48 overflow-y-auto">
                        @foreach ($genres as $g)
                            <label class="flex items-center gap-2 text-sm bg-yellow-100 px-3 py-1 rounded-full cursor-pointer">
                                <input
                                    type="checkbox"
                                    wire:model.live="genresFilter"
                                    value="{{ $g->id }}"
                                    class="accent-yellow-400">
                                {{ $g->name }}
                            </label>
                        @endforeach
                    </div>

                    @if (!empty($genresFilter))
                        <div class="flex flex-wrap gap-1 mt-2">
                            @foreach ($genres as $g)
                                @if (in_array($g->id, $genresFilter))
                                    <span class="px-2 py-1 text-xs bg-yellow-200 rounded-full">
                                        {{ $g->name }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- ================= TABLE ================= --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm border-separate border-spacing-y-3">

            <thead class="text-gray-500 text-xs">
                <tr>
                    <th class="px-2">Cover</th>
                    <th class="px-2">Title</th>
                    <th class="px-2">Year</th>
                    <th class="px-2">Type</th>
                    <th class="px-2">Genres</th>
                    <th class="px-2">Trailer</th>
                    <th class="px-2">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($movies as $movie)
                    <tr class="bg-gray-50 rounded-xl shadow-sm">

                        {{-- COVER --}}
                        <td class="px-3 py-3">
                            <img
                                src="{{ $movie->thumbnail }}"
                                class="w-14 h-14 object-cover rounded-lg">
                        </td>

                        {{-- TITLE --}}
                        <td class="px-3 font-semibold text-blue-900">
                            {{ $movie->title }}
                        </td>

                        {{-- YEAR --}}
                        <td class="px-3">
                            {{ $movie->year }}
                        </td>

                        {{-- TYPE --}}
                        <td class="px-3 uppercase text-xs font-semibold text-gray-600">
                            {{ $movie->type }}
                        </td>

                        {{-- GENRES --}}
                        <td class="px-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach ($movie->genres as $genre)
                                    <span class="px-2 py-1 text-xs bg-yellow-200 rounded-full">
                                        {{ $genre->name }}
                                    </span>
                                @endforeach
                            </div>
                        </td>

                        {{-- TRAILER --}}
                        <td class="px-3">
                            @if ($movie->trailer_url)
                                <a href="{{ $movie->trailer_url }}"
                                target="_blank"
                                class="text-blue-600 underline text-xs">
                                    Watch
                                </a>
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>

                        {{-- ACTIONS --}}
                        <td class="px-3">
                            <div class="flex gap-2">
                                <button
                                    wire:click="openEditModal({{ $movie->id }})"
                                    class="px-3 py-1 text-xs rounded-full bg-blue-500 text-white hover:bg-blue-600">
                                    Edit
                                </button>

                                <button
                                    wire:click="confirmDelete({{ $movie->id }})"
                                    class="px-3 py-1 text-xs rounded-full bg-red-400 text-white hover:bg-red-500">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-400">
                            No movies found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- ================= PAGINATION ================= --}}
    @if ($movies->hasPages())
        <div class="flex justify-between items-center mt-4 px-2">

            <button
                wire:click="previousPage"
                wire:loading.attr="disabled"
                @disabled($movies->onFirstPage())
                class="px-4 py-2 rounded-full text-sm font-semibold
                    bg-white border shadow hover:bg-yellow-100
                    disabled:opacity-40 disabled:cursor-not-allowed">
                ⬅ Previous
            </button>

            <span class="text-sm text-gray-500">
                Page {{ $movies->currentPage() }} of {{ $movies->lastPage() }}
            </span>

            <button
                wire:click="nextPage"
                wire:loading.attr="disabled"
                @disabled(!$movies->hasMorePages())
                class="px-4 py-2 rounded-full text-sm font-semibold
                    bg-white border shadow hover:bg-yellow-100
                    disabled:opacity-40 disabled:cursor-not-allowed">
                Next ➡
            </button>

        </div>
    @endif

</div>
