<?php

namespace App\Livewire\Admin\Movies;

use Livewire\Component;
use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Support\Str;

class Edit extends Component
{
    public Movie $movie;

    public $title;
    public $year;
    public $type;
    public $thumbnail;
    public $trailer_url;
    public $description;
    public array $selectedGenres = [];

    public function mount(int $movieId)
{
    $this->movie = Movie::with('genres')->findOrFail($movieId);

    $this->title = $this->movie->title;
    $this->year = $this->movie->year;
    $this->type = $this->movie->type;
    $this->thumbnail = $this->movie->thumbnail;
    $this->trailer_url = $this->movie->trailer_url;
    $this->description = $this->movie->description;

    $this->selectedGenres = $this->movie
        ->genres
        ->pluck('id')
        ->toArray();
}

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'year' => 'required|integer',
            'type' => 'required',
            'thumbnail' => 'nullable|string',
            'trailer_url' => 'nullable|string',
            'description' => 'nullable|string',
            'selectedGenres' => 'array',
        ]);

        $this->movie->update([
            'title' => $this->title,
            'year' => $this->year,
            'type' => $this->type,
            'thumbnail' => $this->thumbnail,
            'trailer_url' => $this->trailer_url,
            'description' => $this->description,
        ]);
        $this->movie->genres()->sync($this->selectedGenres);
        $this->dispatch('movieUpdated');
        session()->flash('success', 'Movie updated successfully');
    }

    public function render()
    {
        return view('livewire.admin.movies.edit', [
            'genres' => Genre::all(),
        ]);
    }
}
