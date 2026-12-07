<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        User::create($request->safe()->only(['name', 'email', 'password', 'role']));

        return redirect()->route('login')->with('status', '✅ Registrasi berhasil. Silakan masuk dengan akun Anda.');
    }
}
