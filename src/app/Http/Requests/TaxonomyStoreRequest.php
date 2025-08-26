<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\TaxonomyTypes;
use App\Models\ReferenceTaxonomy;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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
                Rule::unique(ReferenceTaxonomy::getModel()->getTable(), 'slug')
                    ->where(fn (Builder $query) => $query->where('tour_operator_id', $this->user()->tourOperator->id))
                    ->ignore($id),
            ],
            'type' => ['sometimes', 'string', Rule::in(TaxonomyTypes::getValues())],
            'description' => ['nullable', 'string'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists(ReferenceTaxonomy::getModel()->getTable(), 'id')->where(function (Builder $query): void {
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
        $taxonomyTypes = implode(', ', TaxonomyTypes::getValues());

        return [
            'title.required' => 'Значение :attribute не должно быть пустым',
            'title.min' => 'Значение должно превышать :min символа',
            'title.max' => 'Значение не должно превышать :max символов',
            'type.required' => 'Не указан тип',
            'type.min' => 'Значение должно превышать :min символа',
            'type.max' => 'Значение не должно превышать :max символов',
            'type.in' => "Неверное значение :attribute. Допустимые значения: {$taxonomyTypes}",
            'parent_id.exists' => 'Неверное значение',
            'parent_id.not_in' => 'Неверное значение',
            'required' => 'Значение не должно быть пустым',
            'string' => 'Значение должно быть строкой',
            'integer' => 'Значение должно быть числом',
            'array' => 'Значение должно быть массивом',
            'unique' => 'Значение :attribute должно быть уникально',
            'digits_between' => 'Значение должно содержать от :min до :max цифр.',
        ];
    }

    /**
     * {@inheritDoc}
     */
    protected function prepareForValidation(): void
    {
        $id = $this->route('taxonomy');

        if ($id) {
            $found = ReferenceTaxonomy::query()
                ->where('tour_operator_id', $this->user()->tourOperator->id)
                ->find($id);

            if (! $found) {
                throw new NotFoundHttpException();
            }
        }
    }
}
