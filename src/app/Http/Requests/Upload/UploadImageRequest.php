<?php

declare(strict_types=1);

namespace App\Http\Requests\Upload;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UploadImageRequest extends FormRequest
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
            'images' => ['required', 'array'],
            'images.*' => [
                'required',
                File::image()
                    ->types(config('app.upload.allowed_image_types'))
                    ->max(config('app.upload.image_max_size'))
                    ->dimensions(
                        Rule::dimensions()
                            ->maxWidth(5000)
                            ->maxHeight(5000)
                            ->minWidth(10)
                            ->minHeight(10)
                    ),
            ],
            'gallery' => ['sometimes', 'string', 'max:255'],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string', 'max:1000'],
            'is_featured' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'images.required' => 'Пожалуйста, выберите хотя бы одно изображение',
            'images.*.image' => 'Файл должен быть изображением',
            'images.*.max' => 'Размер изображения не должен превышать '.config('app.upload.image_max_size').'KB',
            'images.*.dimensions' => 'Недопустимые размеры изображения. Минимальный размер: 10x10px, максимальный: 5000x5000px',
        ];
    }
}
