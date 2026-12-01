<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'regex:/^[а-яА-ЯёЁ\s\-]+$/u',
            ],
            'phone' => ['required', 'string', 'regex:/^[0-9+\s\-\(\)]{10,20}$/'],
            'email' => ['required', 'email', 'unique:users,email,' . auth()->id()],
            'password' => [
                'nullable',
                'string',
                'min:6',
                'max:20',
                'regex:/[0-9]/',
                'regex:/[a-zA-Z]/',
            ],
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'consent_personal' => 'accepted',
        ], [
            'name.regex'        => 'Имя должно содержать только русские буквы',
            'name.max'          => 'Имя не должно превышать 150 символов',
            'password.min'      => 'Пароль должен содержать минимум 6 символов',
            'password.max'      => 'Пароль не должен превышать 20 символов',
            'password.regex'    => 'Пароль должен содержать буквы и цифры',
            'avatar.image'      => 'Аватар должен быть изображением',
            'avatar.mimes'      => 'Допустимые форматы: JPG, PNG, WebP',
            'avatar.max'        => 'Размер аватара не должен превышать 2 МБ',
            'consent_personal.accepted' => 'Необходимо согласие на обработку персональных данных',
        ]);

        // ✅ СОБИРАЕМ ДАННЫЕ — вот чего не хватало
        $data = $request->only(['name', 'phone', 'email']);

        // Загрузка аватара
        if ($request->hasFile('avatar')) {
            if ($user->avatar && file_exists(public_path('images/avatars/' . $user->avatar))) {
                unlink(public_path('images/avatars/' . $user->avatar));
            }

            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/avatars'), $filename);
            $data['avatar'] = $filename;
        }

        // Хэширование пароля (если указан) — берём из $request, а не из $data
        if (!empty($request->input('password'))) {
            $data['password'] = Hash::make($request->input('password'));
        }

        // Булевы значения из чекбоксов
        $data['consent_personal'] = $request->boolean('consent_personal');
        $data['consent_notifications'] = $request->boolean('consent_notifications');

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'Профиль обновлён');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Удаляем аватар
        if ($user->avatar && file_exists(public_path('images/avatars/' . $user->avatar))) {
            unlink(public_path('images/avatars/' . $user->avatar));
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
