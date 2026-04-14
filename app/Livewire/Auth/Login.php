<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email;
    public $password;

    public function login()
    {
        $credenciais = [
            'email' => $this->email,
            'password' => $this->password,
        ];

        if (Auth::attempt($credenciais)) {
            session()->regenerate();
            return redirect()->route('dashboard');
        }

        session()->flash('error', 'Email ou senha inválidos.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}