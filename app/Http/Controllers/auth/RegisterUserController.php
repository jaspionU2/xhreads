<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\auth\RegisterUserRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class RegisterUserController extends Controller
{
    public function create()
    {
        return view('pages.registrar');
    }

    public function registerUser(RegisterUserRequest $request)
    {
        $data = $request->validated();

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        $user->saveOrFail();

        event(new Registered($user));

        Auth::login($user);

        Session::regenerate();

        return redirect()->route('verification.notice')->with('title', 'usuário cadastro com sucesso!.');
    }
}
