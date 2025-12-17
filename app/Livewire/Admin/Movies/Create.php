<?php
namespace App\Livewire\Admin\Movies;

use Livewire\Component;
use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Support\Str;

class Create extends Component
{
    public $title;
    public $year;
    public $type = 'movie';
    public $thumbnail;
    public $trailer_url;
    public $description;
    public array $selectedGenres = [];

    public function save()
    {
        $this->validate([
            'title' => 'required',
            'year' => 'required|numeric',
            'type' => 'required|in:movie,tv',
            'selectedGenres' => 'required|array|min:1',
        ]);

        $movie = Movie::create([
            'title' => $this->title,
            'slug' => $this->generateUniqueSlug($this->title),
            'year' => $this->year,
            'type' => $this->type,
            'thumbnail' => $this->thumbnail,
            'trailer_url' => $this->trailer_url,
            'description' => $this->description,
        ]);

        $movie->genres()->sync($this->selectedGenres);
        $this->dispatch('movieCreated');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.movies.create', [
            'genres' => Genre::all(),
        ]);
    }

    protected function generateUniqueSlug($title)
{
    $slug = Str::slug($title);
    $originalSlug = $slug;
    $count = 1;

    while (Movie::where('slug', $slug)->exists()) {
        $slug = $originalSlug . '-' . $count++;
    }

    return $slug;
}
}
