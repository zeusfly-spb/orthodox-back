<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class NewPasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return ! auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:100', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:40', 'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers(),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'token.required' => 'Не указан токен',
            'token.string' => 'Токен не должен превышать 255 символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать 100 символов',
            'email.exists' => 'Недействительный email',
            'password.required' => 'Не указан пароль',
            'password.min' => 'Пароль должен превышать 8 символов',
            'password.max' => 'Пароль не должен превышать 40 символов',
            'password_confirmation.required' => 'Подтвердите пароль',
            'password.confirmed' => 'Пароли не совпадают',
            'password.letters' => 'Пароль должен содержать буквы',
            'password.mixed' => 'Пароль должен содержать хотя бы одну заглавную и одну строчную букву',
            'password.numbers' => 'Пароль должен содержать цифры',
            'password.symbols' => 'Пароль должен содержать специальные символы',
        ];
    }
}
