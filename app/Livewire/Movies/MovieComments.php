<?php

namespace App\Livewire\Movies;

use Livewire\Component;

class MovieComments extends Component
{
    public bool $open = false;

    public int $movieId = 0;
    public string $movieTitle = '';

    public string $newComment = '';

    public array $commentsByMovie = [];

    protected $listeners = ['openComments'];

    public function openComments($payload = [])
{
    $this->movieId    = $payload['movieId'] ?? 0;
    $this->movieTitle = $payload['title'] ?? '';
    $this->open = true;

    if (!isset($this->commentsByMovie[$this->movieId])) {
        $this->commentsByMovie[$this->movieId] = [];
    }
}


    public function close()
    {
        $this->open = false;
        $this->newComment = '';
    }

    public function post()
    {
        if (!$this->movieId || trim($this->newComment) === '') return;

        $this->commentsByMovie[$this->movieId][] = [
            'author' => 'Anonymous Kid',
            'text'   => $this->newComment,
            'time'   => now()->format('d/m/Y H:i'),
        ];

        $this->newComment = '';
    }

    public function getCommentsProperty()
    {
        return $this->commentsByMovie[$this->movieId] ?? [];
    }

    public function render()
    {
        return view('livewire.movies.movie-comments');
    }
}
