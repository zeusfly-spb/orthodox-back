<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaxonomyStoreRequest extends FormRequest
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
        $id = $this->route('taxonomy');

        return [
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('taxonomies', 'slug')
                    ->where(fn (Builder $query) => $query->where('tour_operator_id', $this->user()->tourOperator->id))
                    ->ignore($id),
            ],
            'type' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('taxonomies', 'id')->where(function (Builder $query): void {
                    $query->where('tour_operator_id', $this->user()->tourOperator->id);
                    if ($this->input('type')) {
                        $query->where('type', $this->input('type'));
                    }
                }),
                Rule::notIn([$id]),
            ],
            'sort_order' => ['nullable', 'integer'],
            'meta' => ['nullable', 'array'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Не указано имя',
            'name.min' => 'Поле должно превышать 3 символа',
            'name.max' => 'Поле не должно превышать 255 символов',
            'type.required' => 'Не указан тип',
            'type.min' => 'Поле должно превышать 3 символа',
            'type.max' => 'Поле не должно превышать 255 символов',
            'parent_id.exists' => 'Неверное значение',
            'parent_id.not_in' => 'Неверное значение',
            'required' => 'Поле не должно быть пустым',
            'string' => 'Поле должно быть строкой',
            'integer' => 'Поле должно быть числом',
            'array' => 'Поле должно быть массивом',
            'unique' => 'Поле должно быть уникально',
            'digits_between' => 'Поле должно содержать от :min до :max цифр.',
        ];
    }
}
