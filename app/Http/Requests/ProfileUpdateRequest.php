<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:6',
                'regex:/^[\p{Cyrillic}\s]+$/u',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^[0-9+\s\-()]{10,20}$/',
                'max:20',
            ],
            'password' => [
                'nullable',
                Password::min(8)
                    ->letters()
                    ->numbers(),
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'consent_personal' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'ФИО обязательно для заполнения.',
            'name.min' => 'ФИО должно содержать минимум 6 символов.',
            'name.regex' => 'ФИО должно содержать только русские буквы и пробелы.',
            'name.max' => 'ФИО не должно превышать 255 символов.',

            'email.required' => 'Email обязателен для заполнения.',
            'email.email' => 'Введите корректный email адрес.',
            'email.unique' => 'Этот email уже используется.',

            'phone.required' => 'Телефон обязателен для заполнения.',
            'phone.regex' => 'Телефон должен содержать только цифры, +, пробелы, скобки и дефисы.',

            'password.min' => 'Пароль должен быть минимум 8 символов.',
            'password.letters' => 'Пароль должен содержать буквы.',
            'password.numbers' => 'Пароль должен содержать цифры.',

            'avatar.image' => 'Файл должен быть изображением.',
            'avatar.mimes' => 'Допустимые форматы: JPG, JPEG, PNG.',
            'avatar.max' => 'Размер файла не должен превышать 2 МБ.',

            'consent_personal.accepted' => 'Необходимо согласие на обработку персональных данных.',
        ];
    }
}
