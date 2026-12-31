<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;

it('applies the hosting drivers to the framework config', function () {
    expect(config('cache.default'))->toBe(config('pressmedia.drivers.cache'))
        ->and(config('session.driver'))->toBe(config('pressmedia.drivers.session'))
        ->and(config('queue.default'))->toBe(config('pressmedia.drivers.queue'))
        ->and(config('scout.driver'))->toBe(config('pressmedia.drivers.search'));
});

it('forbids lazy loading outside production', function () {
    expect(Model::preventsLazyLoading())->toBeTrue();
});
