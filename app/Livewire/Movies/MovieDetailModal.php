<?php

namespace App\Livewire\Movies;

use Livewire\Component;
use App\Models\Movie;

class MovieDetailModal extends Component
{
    public bool $open = false;
    public ?Movie $movie = null;

    protected $listeners = ['openMovieDetail'];

public function openMovieDetail($payload)
{
    $this->movie = Movie::find($payload['movieId']);
    $this->open = true;
}


    public function close()
    {
        $this->open = false;
        $this->movie = null;
    }

    public function render()
    {
        return view('livewire.movies.movie-detail-modal');
    }
}
