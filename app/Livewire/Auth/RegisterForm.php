<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterForm extends Component
{
    public $name;
    public $username;
    public $email;
    public $password;
    public $password_confirmation;

    public function register()
    {
        $this->validate([
            'name' => 'required|min:3',
            'username' => 'required|min:3|max:50|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:4|same:password_confirmation',
        ]);

        User::create([
            'name' => $this->name,
            'username' => strtolower($this->username),
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'user',
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat!');
    }

    public function render()
    {
        return view('livewire.auth.register-form');
    }
}
