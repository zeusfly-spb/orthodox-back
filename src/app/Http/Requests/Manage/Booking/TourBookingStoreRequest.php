<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Booking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourBookingStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tour_id' => ['required', 'numeric',
                Rule::exists('tours', 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'firstname' => ['required', 'string', 'min:3', 'max:255'],
            'lastname' => ['required', 'string', 'min:3', 'max:255'],
            'patronymic' => ['nullable', 'string', 'min:3', 'max:255'],
            'email' => ['nullable', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:100'],
            'passport_series' => ['nullable', 'digits:4'],
            'passport_number' => ['nullable', 'digits:6'],
            'passport_unit_name' => ['nullable', 'string', 'max:255'],
            'passport_unit_code' => ['nullable', 'string', 'max:255'],
            'passport_issue_date' => ['nullable', 'date'],
            'passport_birth_date' => ['nullable', 'date'],
            'passport_birth_place' => ['nullable', 'string', 'max:255'],
            'passport_address' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:255'],
            'snils' => ['nullable', 'digits:11'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tour_id.required' => 'Не указан тур',
            'tour_id.exists' => 'Тур не найден',
            'firstname.required' => 'Не указано имя',
            'firstname.min' => 'Поле должно превышать 3 символа',
            'firstname.max' => 'Поле не должно превышать 255 символов',
            'lastname.required' => 'Не указана фамилия',
            'lastname.min' => 'Поле должно превышать 3 символа',
            'lastname.max' => 'Поле не должно превышать 255 символов',
            'patronymic.required' => 'Не указано отчество',
            'patronymic.min' => 'Поле должно превышать 3 символа',
            'patronymic.max' => 'Поле не должно превышать 255 символов',
            'email.required' => 'Не указан email',
            'email.email' => 'Недействительный email',
            'email.max' => 'Email не должен превышать 100 символов',
            'phone.required' => 'Не указан телефон',
            'phone.max' => 'Телефон не должен превышать 100 символов',
            'passport_series.digits' => 'Поле должно содержать 4 цифры',
            'passport_number.digits' => 'Поле должно содержать 6 цифр',
            'passport_unit_name.required' => 'Не указано кем выдан',
            'passport_unit_code.required' => 'Не указан код подразделения',
            'passport_issue_date.required' => 'Не указана дата выдачи',
            'passport_birth_date.required' => 'Не указана дата рождения',
            'passport_birth_place.required' => 'Не указано место рождения',
            'passport_address.required' => 'Не указан адрес',
            'gender.required' => 'Не указан пол',
            'gender.max' => 'Поле не должно превышать 255 символов',
            'snils.digits' => 'Поле должно содержать 11 цифр',
            'numeric' => 'Поле должно быть числом',
            'string' => 'Поле должно быть строкой',
            'date' => 'Поле должно быть датой',
        ];
    }
}
