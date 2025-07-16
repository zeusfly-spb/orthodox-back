<?php

declare(strict_types=1);

namespace App\Http\Requests\Upload;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class UploadFileRequest extends FormRequest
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
            'files' => ['required', 'array'],
            'files.*' => [
                'required',
                File::types(config('app.upload.allowed_file_types'))->max(config('app.upload.file_max_size')),
            ],
            'collection' => ['sometimes', 'string', 'max:255'],
            'custom_properties' => ['sometimes', 'array'],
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
            'files.required' => 'Пожалуйста, выберите хотя бы один файл',
            'files.*.required' => 'Файл не может быть пустым',
            'files.*.types' => 'Недопустимый тип файла. Разрешены: документы, архивы, аудио и видео',
            'files.*.max' => 'Размер файла не должен превышать '.config('app.upload.file_max_size').'KB',
        ];
    }
}
