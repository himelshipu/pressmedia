<?php

declare(strict_types=1);

namespace Tests\Fixtures\Modules\Sample;

use App\Support\Modules\ModuleServiceProvider;

class SampleServiceProvider extends ModuleServiceProvider
{
    public function feature(): string
    {
        return 'video';
    }
}
