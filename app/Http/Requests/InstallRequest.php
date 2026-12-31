<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Support\Installer;
use Illuminate\Foundation\Http\FormRequest;

class InstallRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $rules = Installer::rules();
        $rules['superadmin_password'][] = 'confirmed';
        $rules['admin_password'][] = 'confirmed';

        return $rules;
    }
}
