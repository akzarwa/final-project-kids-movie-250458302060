<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'year',
        'type',
        'thumbnail',
        'trailer_url',
    ];

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    public function reviews()
{
    return $this->hasMany(Review::class);
}

}
