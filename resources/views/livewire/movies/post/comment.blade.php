<div class="mt-3">

    @auth
        <form wire:submit.prevent="submit" class="mb-3">
            <textarea
                wire:model.defer="comment_text"
                class="w-full p-2 border rounded text-sm"
                placeholder="Tulis komentar..."
            ></textarea>

            @error('comment_text')
                <p class="text-xs text-red-500">{{ $message }}</p>
            @enderror

            <button class="mt-1 px-3 py-1 bg-blue-600 text-white text-xs rounded">
                Kirim
            </button>
        </form>
    @endauth

    @foreach ($comments as $comment)
        <div class="bg-gray-100 p-2 rounded mb-2">
            <div class="flex justify-between">
                <div>
                    <p class="text-xs font-semibold">
                        {{ $comment->user->name }}
                    </p>
                    <p class="text-sm">
                        {{ $comment->comment_text }}
                    </p>
                </div>

                @if ($comment->user_id === auth()->id())
                    <button
                        wire:click="delete({{ $comment->id }})"
                        class="text-xs text-red-500"
                    >
                        Hapus
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</div>
