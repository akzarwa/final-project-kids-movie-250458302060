<?php

namespace App\Livewire\Admin\Movies;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Movie;
use App\Models\Genre;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // ===== FILTER =====
    public string $search = '';
    public array $genresFilter = [];

    // ===== MODALS =====
    public bool $showCreateModal = false;
    public bool $showEditModal = false;
    public bool $showDeleteModal = false;

    public ?int $editingMovieId = null;
    public ?int $deleteId = null;

    // ===== FILTER EVENTS =====
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedGenresFilter()
    {
        $this->resetPage();
    }

    // ===== CREATE =====
    public function openCreateModal()
    {
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
    }

    // ===== EDIT =====
    public function openEditModal(int $movieId)
    {
        $this->editingMovieId = $movieId;
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingMovieId = null;
    }

    // ===== DELETE =====
    public function confirmDelete(int $id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function delete()
    {
        Movie::findOrFail($this->deleteId)->delete();
        $this->cancelDelete();
        session()->flash('success', 'Movie deleted successfully');
    }

    // ===== REFRESH =====
    public function refreshData()
    {
        $this->reset(['search', 'genresFilter']);
        $this->resetPage();
        $this->dispatch('toast', message: '🔄 Data refreshed!');
    }

    // ===== LISTENERS =====
    protected $listeners = [
        'movieCreated' => 'closeCreateModal',
        'movieUpdated' => 'closeEditModal',
    ];

    // LIVEWIRE CHART DATA
    public function getGenreChartData()
    {
        return Genre::withCount('movies')
            ->orderByDesc('movies_count')
            ->get()
            ->map(fn ($g) => [
                'label' => $g->name,
                'value' => $g->movies_count,
            ]);
    }

    // ================= RENDER =================
    public function render()
    {
        return view('livewire.admin.movies.index', [
            'movies' => Movie::with('genres')
                ->when($this->search, fn ($q) =>
                    $q->where('title', 'like', "%{$this->search}%")
                )
                ->when($this->genresFilter, fn ($q) =>
                    $q->whereHas('genres', fn ($g) =>
                        $g->whereIn('genres.id', $this->genresFilter)
                    )
                )
                ->latest()
                ->paginate(4),

            'genres' => Genre::orderBy('name')->get(),
            'chartData' => $this->getGenreChartData(),
        ]);
    }
}
