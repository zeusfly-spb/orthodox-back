<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Models\TourOperator\TourOperator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class SignUpRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'max:40', 'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers(),
            ],
            'tour_operator_id' => ['required', 'numeric',
                Rule::exists(TourOperator::getModel()->getTable(), 'id')->where('is_active', true),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Не указано имя',
            'name.min' => 'Имя должно превышать 3 символа',
            'name.max' => 'Имя не должно превышать 255 символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать 100 символов',
            'email.unique' => 'Недействительный email',
            'password.required' => 'Не указан пароль',
            'password.min' => 'Пароль должен превышать 8 символов',
            'password.max' => 'Пароль не должен превышать 40 символов',
            'password_confirmation.required' => 'Подтвердите пароль',
            'password.confirmed' => 'Пароли не совпадают',
            'password.letters' => 'Пароль должен содержать буквы',
            'password.mixed' => 'Пароль должен содержать хотя бы одну заглавную и одну строчную букву',
            'password.numbers' => 'Пароль должен содержать цифры',
            'password.symbols' => 'Пароль должен содержать специальные символы',
            'numeric' => 'Значение :attribute должно быть числом',
            'tour_operator_id' => 'Неверное значение',
        ];
    }
}
