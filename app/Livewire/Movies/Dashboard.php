<?php

namespace App\Livewire\Movies;

use Livewire\Component;
use App\Models\Movie;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.movies.dashboard', [
            'movies' => Movie::latest()->get(),
        ]);
    }
}
