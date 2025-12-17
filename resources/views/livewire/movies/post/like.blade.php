<button
    wire:click="toggle"
    class="text-sm flex items-center gap-1"
>
    {{ $liked ? '❤️' : '🤍' }}
    <span>{{ $count }}</span>
</button>
