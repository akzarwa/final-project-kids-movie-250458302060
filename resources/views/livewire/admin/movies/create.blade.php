<div class="text-sm">

    <h2 class="text-lg font-extrabold text-blue-900 mb-3 flex items-center gap-2">
        🎬 Add Movie
    </h2>

    <form wire:submit.prevent="save" class="space-y-3">

        {{-- TITLE --}}
        <div>
            <label class="font-semibold text-blue-900 text-xs">Title</label>
            <input
                type="text"
                wire:model.defer="title"
                class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-yellow-200"
                placeholder="Movie title"
            >
            @error('title')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- YEAR + TYPE --}}
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label class="font-semibold text-blue-900 text-xs">Year</label>
                <input
                    type="number"
                    wire:model.defer="year"
                    class="w-full px-3 py-2 border rounded-lg text-sm"
                    placeholder="2024"
                >
            </div>

            <div>
                <label class="font-semibold text-blue-900 text-xs">Type</label>
                <select
                    wire:model.defer="type"
                    class="w-full px-3 py-2 border rounded-lg text-sm"
                >
                    <option value="movie">Movie</option>
                    <option value="tv">TV Series</option>
                </select>
            </div>
        </div>

        {{-- GENRES --}}
        <div>
            <label class="font-semibold text-blue-900 text-xs">
                Genres
            </label>

            <div class="grid grid-cols-2 gap-x-3 gap-y-1 mt-1">
                @foreach ($genres as $genre)
                    <label class="flex items-center gap-2 text-xs cursor-pointer">
                        <input
                            type="checkbox"
                            wire:model="selectedGenres"
                            value="{{ $genre->id }}"
                            class="accent-yellow-400"
                        >
                        {{ $genre->name }}
                    </label>
                @endforeach
            </div>

            @error('selectedGenres')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- THUMBNAIL --}}
        <div>
            <label class="font-semibold text-blue-900 text-xs">Thumbnail URL</label>
            <input
                type="text"
                wire:model.defer="thumbnail"
                class="w-full px-3 py-2 border rounded-lg text-sm"
                placeholder="https://image.jpg"
            >
        </div>

        {{-- TRAILER --}}
        <div>
            <label class="font-semibold text-blue-900 text-xs">Trailer URL</label>
            <input
                type="text"
                wire:model.defer="trailer_url"
                class="w-full px-3 py-2 border rounded-lg text-sm"
                placeholder="https://youtube.com/..."
            >
        </div>

        {{-- DESCRIPTION --}}
        <div>
            <label class="font-semibold text-blue-900 text-xs">Description</label>
            <textarea
                wire:model.defer="description"
                rows="3"
                class="w-full px-3 py-2 border rounded-lg text-sm resize-none"
                placeholder="Short description..."
            ></textarea>
        </div>

        {{-- ACTIONS --}}
        <div class="flex justify-end gap-2 pt-2">
            <button
                type="button"
                wire:click="$dispatch('movieCreated')"
                class="px-3 py-1.5 rounded-full bg-gray-200 text-xs font-semibold hover:bg-gray-300"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="px-4 py-1.5 rounded-full bg-yellow-300 text-xs font-bold text-blue-900 hover:bg-yellow-400"
            >
                Save
            </button>
        </div>
    </form>
</div>
