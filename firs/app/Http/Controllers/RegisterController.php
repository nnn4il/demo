<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'min:3', 'max:50', 'unique:users,login', 'alpha_dash'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'full_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'regex:/^(\+7|8)\d{10}$/'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
        ], [
            'phone.regex' => 'Телефон: формат +7XXXXXXXXXX или 8XXXXXXXXXX',
            'password' => 'Пароль: минимум 8 символов, буквы и цифры',
        ]);

        $user = User::create($data);
        Auth::login($user);

        return redirect()->route('requests.index');
    }
}
