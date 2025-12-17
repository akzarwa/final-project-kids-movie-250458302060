<?php

namespace App\Livewire\Movies;

use Livewire\Component;
use App\Models\Movie;

class UserIndex extends Component
{
    public function render()
    {
        return view('livewire.movies.user-index', [
            'movieData' => Movie::with('genres')
                ->latest()
                ->get()
                ->map(fn ($m) => [
                    'id'    => $m->id,
                    'title' => $m->title,
                    'year'  => $m->year,
                    'type'  => $m->type,
                    'img'   => $m->thumbnail,
                ]),
        ]);
    }
}
