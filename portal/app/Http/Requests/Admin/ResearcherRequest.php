<?php

namespace App\Http\Requests\Admin;

use App\Models\Researcher;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResearcherRequest extends FormRequest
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
        $researcher = $this->route('researcher');
        $researcherId = $researcher instanceof Researcher ? $researcher->getKey() : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'nidn' => ['nullable', 'string', 'max:30', Rule::unique('researchers', 'nidn')->ignore($researcherId)],
            'study_program_id' => ['nullable', 'integer', 'exists:study_programs,id'],
            'expertise' => ['nullable', 'string', 'max:255'],
            'photo_url' => ['nullable', 'string', 'max:2048', 'regex:#^(https?://|/)#'],
        ];
    }
}
