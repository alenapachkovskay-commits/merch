<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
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
            'password.min'    => 'Пароль должен содержать минимум 6 символов',
            'password.max'    => 'Пароль не должен превышать 20 символов',
            'password.regex'  => 'Пароль должен содержать буквы и цифры',
            'password.confirmed' => 'Пароли не совпадают',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}
