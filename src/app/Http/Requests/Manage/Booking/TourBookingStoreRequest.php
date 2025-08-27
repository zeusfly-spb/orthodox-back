<?php

declare(strict_types=1);

namespace App\Http\Requests\Manage\Booking;

use App\Enums\BookingStatuses;
use App\Enums\PaymentStatuses;
use App\Http\Requests\Manage\Customer\CustomerStoreRequest;
use App\Models\Tour\Tour;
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
        $customerRules = [];
        foreach (CustomerStoreRequest::getCustomerRules() as $field => $rules) {
            $customerRules["customers.*.{$field}"] = $rules;
        }

        return array_merge([
            'tour_id' => ['required', 'numeric',
                Rule::exists(Tour::getModel()->getTable(), 'id')
                    ->where('tour_operator_id', $this->user()->tourOperator->id)
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'status' => ['nullable', 'string', Rule::in(BookingStatuses::getValues())],
            'payment_status' => ['nullable', 'string', Rule::in(PaymentStatuses::getValues())],
            'description' => ['nullable', 'string', 'max:500'],
            'json_attributes' => ['nullable', 'array'],
            'customers' => ['required', 'array', 'min:1'],
        ], $customerRules);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $bookingStatuses = implode(', ', BookingStatuses::getValues());
        $paymentStatuses = implode(', ', PaymentStatuses::getValues());

        $customerMessages = [];
        foreach (CustomerStoreRequest::getCustomerMessages() as $key => $message) {
            $customerMessages["customers.*.{$key}"] = $message;
        }

        return array_merge([
            'tour_id.required' => 'Не указан тур',
            'tour_id.exists' => 'Тур не найден',
            'status.in' => "Неверное значение :attribute. Допустимые значения: {$bookingStatuses}",
            'payment_status.in' => "Неверное значение :attribute. Допустимые значения: {$paymentStatuses}",
            'description.max' => 'Значение не должно превышать :max символов',
            'customers.required' => 'Не указан заказчик',
            'customers.min' => 'Не указан заказчик',
            'numeric' => 'Значение :attribute должно быть числом',
            'array' => 'Значение :attribute должно быть массивом',
            'string' => 'Значение :attribute должно быть строкой',
            'date' => 'Значение :attribute должно быть датой',
        ], $customerMessages);
    }
}
