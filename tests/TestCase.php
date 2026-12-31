<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tests must not depend on a front-end build.
        $this->withoutVite();

        // Keep installer side effects away from the real storage folder.
        config([
            'pressmedia.install_lock' => storage_path('framework/testing/installed.lock'),
            'filesystems.links' => [],
        ]);
        @unlink(storage_path('framework/testing/installed.lock'));
    }
}
