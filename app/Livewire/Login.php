<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Login extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|min:8')]
    public string $password = '';

    public function login(): void
    {
        $validated = $this->validate();

        $user = User::query()->firstOrCreate(
            ['email' => Str::lower($validated['email'])],
            [
                'name' => Str::before($validated['email'], '@') ?: 'Demo User',
                'password' => $validated['password'],
            ]
        );

        Auth::login($user, remember: true);

        if (request()->hasSession()) {
            request()->session()->regenerate();
        }

        session()->flash('status', 'You are now logged in.');

        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render()
    {
        return view('livewire.login')
            ->layout('layouts.app', [
                'title' => 'Login',
            ]);
    }
}
