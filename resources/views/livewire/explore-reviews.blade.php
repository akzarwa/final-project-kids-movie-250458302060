<div class="max-w-7xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold mb-6">Explore Movies</h1>

    {{-- FILTER --}}
    <div class="flex gap-4 mb-6">
        <select wire:model="category">
        <select wire:model="genre">
        <input wire:model.debounce.500ms="search">
    </div>

    {{-- LIST --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($reviews as $review)
            <div class="cartoon">
                <img src="{{ $review->image_url }}">
                <h3>{{ $review->title }}</h3>
            </div>
        @endforeach
    </div>
</div>
