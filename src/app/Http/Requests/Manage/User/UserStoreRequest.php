<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\User;

use App\Enums\Roles;
use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) auth()->user()?->hasRole(Roles::SYSTEM_ADMIN);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'full_name' => ['nullable', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:40', 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Не указано имя',
            'name.min' => 'Значение должно превышать :min символа',
            'name.max' => 'Значение не должно превышать :max символов',
            'full_name.required' => 'Не указано полное имя',
            'full_name.min' => 'Значение должно превышать :min символа',
            'full_name.max' => 'Значение не должно превышать :max символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать :max символов',
            'email.unique' => 'Такой email уже существует',
            'password.required' => 'Не указан пароль',
            'password.min' => 'Пароль должен превышать :min символа',
            'password.max' => 'Пароль не должен превышать :max символов',
            'password.confirmed' => 'Подтвердите пароль',
            'password_confirmation.required' => 'Пароли не совпадают',
        ];
    }
}
