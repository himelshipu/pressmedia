<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\SettingsChanged;
use App\Support\Settings;

class FlushSettingsCache
{
    public function __construct(private readonly Settings $settings)
    {
    }

    public function handle(SettingsChanged $event): void
    {
        $this->settings->flush();
    }
}
