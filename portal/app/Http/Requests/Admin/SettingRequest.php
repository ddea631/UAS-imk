<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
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
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:1000'],
            'rector_welcome' => ['required', 'string', 'max:5000'],
            'vision' => ['required', 'string', 'max:2000'],
            'mission' => ['required', 'string', 'max:5000'],
        ];
    }
}
