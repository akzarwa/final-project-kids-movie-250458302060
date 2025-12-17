<?php

namespace App\Livewire\Movies\Post;

use Livewire\Component;
use App\Models\Comment;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class Comment extends Component
{
    public Review $review;
    public string $comment_text = '';

    protected $rules = [
        'comment_text' => 'required|min:3|max:500',
    ];

    public function submit()
    {
        $this->validate();

        Comment::create([
            'user_id'      => Auth::id(),
            'review_id'    => $this->review->id,
            'comment_text' => $this->comment_text,
        ]);

        $this->reset('comment_text');
    }

    public function delete($id)
    {
        $comment = Comment::findOrFail($id);

        abort_if($comment->user_id !== Auth::id(), 403);

        $comment->delete();
    }

    public function render()
    {
        return view('livewire.movies.post.comment', [
            'comments' => Comment::with('user')
                ->where('review_id', $this->review->id)
                ->latest()
                ->get(),
        ]);
    }
}
