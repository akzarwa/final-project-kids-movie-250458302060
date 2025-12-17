<?php

namespace App\Livewire\Movies\Post;

use Livewire\Component;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class Like extends Component
{
    public Review $review;

    public function toggle()
    {
        Auth::user()
            ->likedReviews()
            ->toggle($this->review->id);
    }

    public function render()
    {
        return view('livewire.movies.post.like', [
            'count' => $this->review->likes()->count(),
            'liked' => Auth::user()
                ? Auth::user()->likedReviews->contains($this->review->id)
                : false,
        ]);
    }
}
