<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SystemSettingsRequest extends FormRequest
{
    /** The settings of the System panel; each is checked by its own rules in config. */
    public const KEYS = ['home_layout', 'header_style', 'theme_color', 'package_expires_at', 'user_limit'];

    public function authorize(): bool
    {
        // The route's "superadmin" middleware has already decided.
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = ['features' => ['sometimes', 'array']];

        foreach (self::KEYS as $key) {
            $rules[$key] = config("pressmedia.settings.{$key}.rules");
        }

        return $rules;
    }
}
