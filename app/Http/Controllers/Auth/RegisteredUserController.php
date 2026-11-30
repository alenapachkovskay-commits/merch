<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'regex:/^[а-яА-ЯёЁ\s\-]+$/u',
            ],
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'string',
                'min:6',
                'max:20',
                'confirmed',
                'regex:/[0-9]/',
                'regex:/[a-zA-Z]/',
            ],
        ], [
            'name.regex'      => 'Имя должно содержать только русские буквы',
            'name.max'        => 'Имя не должно превышать 150 символов',
            'email.unique'    => 'Этот email уже зарегистрирован',
            'password.min'    => 'Пароль должен содержать минимум 6 символов',
            'password.max'    => 'Пароль не должен превышать 20 символов',
            'password.regex'  => 'Пароль должен содержать буквы и цифры',
            'password.confirmed' => 'Пароли не совпадают',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
