<?php

namespace App\Livewire\Admin\Movies;

use Livewire\Component;
use App\Models\Genre;

class GenreChart extends Component
{
    public function getChartDataProperty()
    {
        return Genre::withCount('movies')
            ->orderByDesc('movies_count')
            ->get()
            ->map(fn ($g) => [
                'label' => $g->name,
                'value' => $g->movies_count,
            ]);
    }

    public function render()
    {
        return view('livewire.admin.movies.genre-chart', [
            'chartData' => $this->chartData,
        ]);
    }
}
