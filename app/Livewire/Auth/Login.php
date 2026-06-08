<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';
    public string $password = '';

    public function login()
    {
        $this->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Tambahkan log atau dd() untuk memastikan user ditemukan
        $user = \App\Models\User::query()->where('email', $this->email)->first();

        if (!$user) {
            session()->flash('error', 'Email tidak terdaftar.');
            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate(); // PENTING: Mencegah session fixation
            return redirect()->intended(route('home'));
        }

        session()->flash('error', 'Password salah.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
