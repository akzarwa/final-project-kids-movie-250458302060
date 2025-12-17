<?php

namespace App\Livewire\Admin\Movies;

use Livewire\Component;
use App\Models\Movie;

class Index extends Component
{
    public $showCreateModal = false;

    public function openCreateModal()
    {
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
    }

    public function render()
    {
        return view('livewire.admin.movies.index', [
            'movies' => Movie::latest()->get(),
        ]);
    }
}
