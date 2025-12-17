<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin-auth')]
class AdminLogin extends Component
{
    public $email;
    public $password;

    public function login()
    {
        if (!Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ])) {
            $this->addError('email', 'Invalid credentials');
            return;
        }

        if (!Auth::user()->is_admin) {
            Auth::logout();
            $this->addError('email', 'You are not admin');
            return;
        }

        return redirect()->route('admin.movies.index');
    }

    public function render()
    {
        return view('livewire.auth.admin-login');
    }
}
