<?php

namespace App\Livewire\Movies;

use App\Models\Movie;
use Livewire\Component;

class Show extends Component
{
    public Movie $movie;

    public function mount(Movie $movie)
    {
        $this->movie = $movie;
    }

    public function render()
    {
        return view('livewire.movies.show');
    }
}
