<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

return new class extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function login()
    {
        $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $key = Str::lower($this->email).'|'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Too many attempts. Try again in one minute.',
            ]);
        }

        if (! Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
            'is_admin' => true,
        ], $this->remember)) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'Email or password is incorrect.',
            ]);
        }

        RateLimiter::clear($key);
        request()->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    protected function view($data = [])
    {
        return app('view')->file('C:\Users\souha\Documents\projects\hack-news\storage\framework\views/livewire/views/6b6f5533.blade.php', $data);
    }
};
