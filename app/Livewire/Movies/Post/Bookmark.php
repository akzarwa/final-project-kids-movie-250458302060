<?php

namespace App\Livewire\Movies\Post;

use Livewire\Component;
use App\Models\Movie;
use Illuminate\Support\Facades\Auth;

class Bookmark extends Component
{
    public Movie $movie;

    public function toggle()
    {
        if (!Auth::check()) {
            return;
        }

        Auth::user()
            ->bookmarks()
            ->toggle($this->movie->id);
    }

    public function render()
    {
        return view('livewire.movies.post.bookmark', [
            'bookmarked' => Auth::check()
                ? Auth::user()
                    ->bookmarks()
                    ->where('movie_id', $this->movie->id)
                    ->exists()
                : false,
        ]);
    }
}
