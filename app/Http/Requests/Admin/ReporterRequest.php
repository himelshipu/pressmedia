<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Support\Images;
use Illuminate\Foundation\Http\FormRequest;

class ReporterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:150'],
            'designation' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'facebook' => ['nullable', 'url:http,https', 'max:255'],
            'twitter' => ['nullable', 'url:http,https', 'max:255'],
            'email_public' => ['nullable', 'email', 'max:255'],
            'is_active' => ['boolean'],
            'photo' => ['nullable', ...Images::rules()],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }
}
