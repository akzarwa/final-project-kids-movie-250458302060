<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[layout('layouts.auth')]
class Login extends Component
{
    public string $email = '';
    public string $password = '';

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // ❌ Login gagal
        if (! Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ])) {
            $this->addError('email', 'Email atau password salah');
            return;
        }

        // 🔐 Regenerate session (security)
        request()->session()->regenerate();

        // ✅ Ambil user yang login
        $user = Auth::user();

        // 👑 Admin redirect
        if ($user->role === 'admin') {
        return redirect()->route('admin.movies.index');
        }

        // 👤 User biasa
        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}


