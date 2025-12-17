<div class="max-w-4xl mx-auto">
    <img src="{{ $movie->thumbnail }}" class="rounded mb-4">
    <h1 class="text-3xl font-bold">{{ $movie->title }}</h1>
    <p class="text-gray-600 mb-4">{{ $movie->year }}</p>
    <p>{{ $movie->description }}</p>
</div>
