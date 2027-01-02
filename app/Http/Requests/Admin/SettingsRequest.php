<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Support\Images;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The newsroom's own settings. System settings are not accepted here at all.
 */
class SettingsRequest extends FormRequest
{
    public const TEXT = [
        'site_name', 'tagline', 'editor_name', 'publisher_name', 'contact_address', 'contact_phone',
        'facebook_url', 'youtube_url', 'x_url', 'instagram_url', 'footer_text', 'prayer_city',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Rows left blank in the menu are dropped, not complained about.
        $menu = array_values(array_filter((array) $this->input('menu', []), fn (mixed $item): bool => is_array($item)
            && (! empty($item['id']) || ! empty($item['label']) || ! empty($item['url']))));

        $this->merge(['menu' => $menu]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [];

        foreach (self::TEXT as $key) {
            $rules[$key] = config("pressmedia.settings.{$key}.rules");
        }

        return [
            ...$rules,
            'logo' => ['nullable', ...Images::rules()],
            'favicon' => ['nullable', ...Images::rules()],
            'remove_logo' => ['sometimes', 'boolean'],
            'remove_favicon' => ['sometimes', 'boolean'],
            'menu' => ['present', 'array', 'max:20'],
            'menu.*.type' => ['required', Rule::in(['category', 'page', 'link'])],
            'menu.*.id' => ['required_unless:menu.*.type,link', 'nullable', 'integer'],
            'menu.*.label' => ['required_if:menu.*.type,link', 'nullable', 'string', 'max:50'],
            // A web address or a path of this site; nothing like "javascript:".
            'menu.*.url' => ['required_if:menu.*.type,link', 'nullable', 'string', 'max:255', 'regex:#^(https?://|/(?!/))#i'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['menu.*.url.regex' => __('settings.bad_link')];
    }
}
