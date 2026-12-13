<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\auth\AuthRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function login()
    {
        return view('pages.entrar');
    }
    
    /**
     * Handle an authentication attempt.
     */
    public function authenticate(AuthRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
        ];

        if (Auth::attempt($credentials, (bool) ($data['remember'] ?? false))) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
        ])->onlyInput('email');
    }

    /**
     * Show the password recovery page.
     */
    public function recoveryPassword(): View
    {
        return view('pages.recuperar-senha');
    }
}
