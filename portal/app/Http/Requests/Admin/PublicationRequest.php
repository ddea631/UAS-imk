<?php

namespace App\Http\Requests\Admin;

use App\Models\Publication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'between:1900,'.(date('Y') + 1)],
            'type' => ['required', 'string', Rule::in(array_keys(Publication::typeLabels()))],
            'abstract' => ['nullable', 'string'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'url' => ['nullable', 'string', 'max:2048', 'regex:#^(https?://|/)#'],
            'researchers' => ['required', 'array', 'min:1'],
            'researchers.*' => ['required', 'integer', 'distinct', 'exists:researchers,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'researchers.required' => 'Pilih minimal satu penulis.',
            'researchers.array' => 'Penulis yang dipilih tidak valid.',
            'researchers.min' => 'Pilih minimal satu penulis.',
            'researchers.*.exists' => 'Penulis yang dipilih tidak ditemukan.',
        ];
    }
}
