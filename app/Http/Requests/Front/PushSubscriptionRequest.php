<?php

declare(strict_types=1);

namespace App\Http\Requests\Front;

use App\Support\Push\Push;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class PushSubscriptionRequest extends FormRequest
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
        $keys = $this->isMethod('delete') ? 'nullable' : 'required';

        return [
            'endpoint' => ['required', 'string', 'max:1024', function (string $attribute, mixed $value, Closure $fail) {
                if (! is_string($value) || ! Push::allowsEndpoint($value)) {
                    $fail('validation.url')->translate();
                }
            }],
            'keys.p256dh' => [$keys, 'string', 'max:200', 'regex:/^[A-Za-z0-9_\-+\/=]+$/'],
            'keys.auth' => [$keys, 'string', 'max:100', 'regex:/^[A-Za-z0-9_\-+\/=]+$/'],
        ];
    }
}
