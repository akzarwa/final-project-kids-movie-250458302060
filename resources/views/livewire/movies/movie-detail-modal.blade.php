<div>
    @if ($open && $movie)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">

            <div class="bg-white rounded-2xl p-5 w-96 shadow-xl relative overflow-y-auto max-h-[90vh]">

                {{-- CLOSE --}}
                <button
                    wire:click="close"
                    class="absolute top-2 right-3 text-xl font-bold text-gray-500 hover:text-red-500">
                    ✕
                </button>

                {{-- MOVIE IMAGE --}}
                <img
                    src="{{ $movie->thumbnail }}"
                    class="w-full h-40 object-cover rounded-xl mb-3"
                >

                {{-- TITLE --}}
                <h3 class="text-lg font-bold text-blue-900 text-center">
                    {{ $movie->title }}
                </h3>

                <p class="text-xs text-gray-600 text-center mt-1">
                    {{ $movie->year }} • {{ ucfirst($movie->type) }}
                </p>

                {{-- GENRES --}}
                <div class="flex flex-wrap justify-center gap-1 mt-3">
                    @foreach ($movie->genres as $genre)
                        <span class="px-2 py-1 text-xs bg-yellow-200 rounded-full">
                            {{ $genre->name }}
                        </span>
                    @endforeach
                </div>

                {{-- ACTIONS --}}
                <div class="flex justify-center gap-3 mt-4">
                    {{-- BOOKMARK --}}
                    <livewire:movies.post.bookmark
                        :movie="$movie"
                        :key="'bookmark-'.$movie->id"
                    />

                    {{-- TRAILER --}}
                    <a
                        href="{{ $movie->trailer_url }}"
                        target="_blank"
                        class="px-4 py-2 bg-blue-500 text-white rounded-full text-sm hover:bg-blue-600">
                        ▶ Trailer
                    </a>
                </div>

                {{-- REVIEWS --}}
                <div class="mt-6">
                    <h4 class="text-md font-bold text-blue-900 mb-2">
                        📝 Reviews
                    </h4>

                    @forelse ($movie->reviews as $review)
                        <div class="border rounded-xl p-3 mb-4 bg-gray-50">

                            {{-- REVIEW HEADER --}}
                            <div class="flex justify-between items-center mb-1">
                                <p class="text-sm font-semibold">
                                    {{ $review->user->name }}
                                </p>

                                {{-- LIKE --}}
                                <livewire:movies.post.like
                                    :review="$review"
                                    :key="'like-'.$review->id"
                                />
                            </div>

                            {{-- REVIEW TEXT --}}
                            <p class="text-sm text-gray-700">
                                {{ $review->review_text }}
                            </p>

                            {{-- COMMENTS --}}
                            <div class="mt-3">
                                <livewire:movies.post.comment
                                    :review="$review"
                                    :key="'comment-'.$review->id"
                                />
                            </div>

                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center">
                            Belum ada review.
                        </p>
                    @endforelse
                </div>

            </div>
        </div>
    @endif
</div>
