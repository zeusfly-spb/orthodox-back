<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Booking;

use App\Enums\BookingStatuses;
use App\Enums\PaymentStatuses;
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
                Rule::exists('tours', 'id')
                    ->where('tour_operator_id', $this->user()->tourOperator->id)
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'status' => ['nullable', 'string', Rule::in(BookingStatuses::getValues())],
            'payment_status' => ['nullable', 'string', Rule::in(PaymentStatuses::getValues())],
            'customers' => ['required', 'array', 'min:1'],
            'customers.*.firstname' => ['required', 'string', 'min:2', 'max:255'],
            'customers.*.lastname' => ['required', 'string', 'min:2', 'max:255'],
            'customers.*.patronymic' => ['nullable', 'string', 'min:3', 'max:255'],
            'customers.*.passport_series' => ['required', 'digits:4'],
            'customers.*.passport_number' => ['required', 'digits:6'],
            'description' => ['nullable', 'string', 'max:500'],
            'json_attributes' => ['nullable', 'array'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $bookingStatuses = implode(', ', BookingStatuses::getValues());
        $paymentStatuses = implode(', ', PaymentStatuses::getValues());

        return [
            'tour_id.required' => 'Не указан тур',
            'tour_id.exists' => 'Тур не найден',
            'status.in' => "Такое значение :attribute не найдено. Допустимые значения: {$bookingStatuses}",
            'payment_status.in' => "Такое значение :attribute не найдено. Допустимые значения: {$paymentStatuses}",
            'description.max' => 'Поле не должно превышать 500 символов',
            'customers.required' => 'Не указан заказчик',
            'customers.min' => 'Не указан заказчик',
            'customers.*.firstname.required' => 'Не указано имя',
            'customers.*.firstname.min' => 'Поле должно превышать 3 символа',
            'customers.*.firstname.max' => 'Поле не должно превышать 255 символов',
            'customers.*.lastname.required' => 'Не указана фамилия',
            'customers.*.lastname.min' => 'Поле должно превышать 3 символа',
            'customers.*.lastname.max' => 'Поле не должно превышать 255 символов',
            'customers.*.patronymic.required' => 'Не указано отчество',
            'customers.*.patronymic.min' => 'Поле должно превышать 3 символа',
            'customers.*.patronymic.max' => 'Поле не должно превышать 255 символов',
            'customers.*.passport_series.digits' => 'Поле должно содержать 4 цифры',
            'customers.*.passport_number.digits' => 'Поле должно содержать 6 цифр',
            'numeric' => 'Поле должно быть числом',
            'array' => 'Поле должно быть массивом',
            'string' => 'Поле должно быть строкой',
            'date' => 'Поле должно быть датой',
        ];
    }
}
