<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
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
        $news = $this->route('news');
        $newsId = $news instanceof News ? $news->getKey() : null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('news', 'slug')->ignore($newsId)],
            'content' => ['required', 'string'],
            'image_url' => ['nullable', 'string', 'max:2048', 'regex:#^(https?://|/)#'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
