@if($open)
<div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl w-full max-w-lg p-5 shadow-xl">

        <div class="flex justify-between items-center mb-3">
            <h2 class="font-bold text-lg">
                Comments — {{ $movieTitle }}
            </h2>
            <button wire:click="close" class="text-sm">Close</button>
        </div>

        <textarea
            wire:model.defer="newComment"
            class="w-full border rounded-lg p-2"
            placeholder="Write a comment..."
        ></textarea>

        <button
            wire:click="post"
            class="mt-2 px-4 py-2 bg-blue-500 text-white rounded-lg"
        >
            Post Comment
        </button>

        <div class="mt-4 space-y-2 max-h-60 overflow-y-auto">
            @foreach($this->comments as $c)
                <div class="border rounded-lg p-2">
                    <div class="text-sm font-semibold">
                        {{ $c['author'] }}
                        <span class="text-xs text-gray-500">
                            {{ $c['time'] }}
                        </span>
                    </div>
                    <div class="text-sm">{{ $c['text'] }}</div>
                </div>
            @endforeach
        </div>

    </div>
</div>
@endif
