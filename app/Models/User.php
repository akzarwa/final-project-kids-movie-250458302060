<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Movie;
use App\Models\Review;
use App\Models\Comment;


class User extends Authenticatable
{
    use Notifiable;

    /**
     * =========================
     * BOOKMARK MOVIES
     * =========================
     */
    public function bookmarks()
    {
        return $this->belongsToMany(
            Movie::class,
            'bookmarks',
            'user_id',
            'movie_id'
        );
    }

    /**
     * =========================
     * LIKE REVIEWS
     * =========================
     */
    public function likedReviews()
    {
        return $this->belongsToMany(
            Review::class,
            'likes',
            'user_id',
            'review_id'
        );
    }

    /**
     * =========================
     * USER COMMENTS
     * =========================
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
