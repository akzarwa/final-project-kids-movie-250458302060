<?php

namespace App\Livewire;

use App\Models\Review;
use Livewire\Component;

class ExploreReviews extends Component
{
    public $search = '';
    public $category = null;
    public $genre = null;

    public function render()
    {
        $reviews = Review::with(['categories', 'genres'])
            ->when($this->search, fn ($q) =>
                $q->where('title', 'like', '%'.$this->search.'%')
            )
            ->paginate(8);

        return view('livewire.explore-reviews', compact('reviews'));
    }
}

