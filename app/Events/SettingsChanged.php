<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Setting;
use Illuminate\Foundation\Events\Dispatchable;

class SettingsChanged
{
    use Dispatchable;

    public readonly string $key;

    public function __construct(Setting $setting)
    {
        $this->key = $setting->key;
    }
}
