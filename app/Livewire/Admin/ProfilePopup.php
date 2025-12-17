<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Movie;
use App\Models\Genre;

class ProfilePopup extends Component
{
    public function render()
    {
        $user = Auth::user();

        return view('livewire.admin.profile-popup', [
            'user'        => $user,
            'moviesCount' => Movie::count(),
            'genresCount' => Genre::count(),
            'lastLogin'   => $user->last_login_at
                ? $user->last_login_at->diffForHumans()
                : 'Today',
        ]);
    }
}
