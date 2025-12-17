<div class="min-h-screen bg-gradient-to-b from-sky-200 to-sky-100">

    {{-- NAVBAR --}}
    <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-4">
            <div class="text-5xl">🐣</div>
            <div>
                <h1 class="text-2xl font-extrabold text-blue-900">
                    Watch!t Kids
                </h1>
                <p class="text-sm text-blue-700">
                    Welcome back!
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="px-4 py-2 bg-red-200 hover:bg-red-300 rounded-full text-sm font-semibold">
                Logout
            </button>
        </form>
    </nav>

    {{-- MAIN --}}
    <main class="max-w-7xl mx-auto px-6 py-6">

        <h2 class="text-xl font-bold text-blue-900 mb-4">
            🎬 Latest Movies
        </h2>

        {{-- MOVIE GRID --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach ($movies as $movie)
                <div class="bg-white rounded-xl shadow p-2 hover:scale-105 transition relative">

                    {{-- BOOKMARK (langsung di card) --}}
                    <div class="absolute top-2 right-2 z-10">
                        <livewire:movies.post.bookmark
                            :movie="$movie"
                            :key="'bookmark-'.$movie->id"
                        />
                    </div>

                    {{-- OPEN MODAL --}}
                    <div
                        wire:click="$dispatch('openMovieDetail', {{ $movie->id }})"
                        class="cursor-pointer"
                    >
                        <img
                            src="{{ $movie->thumbnail }}"
                            class="w-full h-32 object-cover rounded-lg"
                        >

                        <div class="mt-2 font-semibold text-blue-900 text-sm text-center">
                            {{ $movie->title }}
                        </div>
                    </div>

                    {{-- ACTION BUTTONS --}}
                    <div class="flex justify-center gap-4 mt-2 text-xs text-gray-600">

                        {{-- LIKE (total dari semua review) --}}
                        <button
                            wire:click="$dispatch('openMovieDetail', {{ $movie->id }})"
                            class="hover:text-red-500"
                        >
                            ❤️ {{ $movie->reviews->sum(fn($r) => $r->likes->count()) }}
                        </button>

                        {{-- COMMENT COUNT --}}
                        <button
                            wire:click="$dispatch('openMovieDetail', {{ $movie->id }})"
                            class="hover:text-blue-500"
                        >
                            💬 {{ $movie->reviews->sum(fn($r) => $r->comments->count()) }}
                        </button>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- MOVIE DETAIL MODAL (ISI COMMENT + LIKE) --}}
        <livewire:movies.movie-detail-modal />

    </main>

</div>
