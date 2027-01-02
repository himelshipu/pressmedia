<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\Features;
use App\Support\Settings;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SetSetting extends Command
{
    protected $signature = 'site:set
        {key : A setting name, or features.<name>}
        {value : "null" clears an optional setting}';

    protected $description = 'Change one site setting, e.g. site:set home_layout magazine';

    public function handle(Settings $settings, Features $features): int
    {
        $key = (string) $this->argument('key');
        $value = (string) $this->argument('value');

        if (Str::startsWith($key, 'features.')) {
            return $this->setFeature($features, Str::after($key, 'features.'), $value);
        }

        /** @var array<string, array{rules: list<string>}> $definitions */
        $definitions = config('pressmedia.settings');

        // The feature list is changed one flag at a time; installed_at never.
        if (! isset($definitions[$key]) || in_array($key, ['features', 'menu', 'installed_at'], true)) {
            $names = array_diff(array_keys($definitions), ['features', 'menu', 'installed_at']);
            $this->components->error('Unknown setting. Use one of: '.implode(', ', $names).', features.<name>');

            return self::FAILURE;
        }

        $typed = match (true) {
            $value === 'null' => null,
            in_array('integer', $definitions[$key]['rules'], true) && ctype_digit($value) => (int) $value,
            default => $value,
        };

        $validator = Validator::make([$key => $typed], [$key => $definitions[$key]['rules']]);

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        $settings->set($key, $typed);
        $this->components->info("{$key} saved.");
        $this->warnIfStale($settings, $key, $typed);

        return self::SUCCESS;
    }

    /**
     * The web server may own cache files that this shell user cannot remove.
     */
    private function warnIfStale(Settings $settings, string $key, mixed $expected): void
    {
        if ($settings->all()[$key] !== $expected) {
            $this->components->warn('The old value is still cached. Fix the permissions of storage/framework/cache, or clear the cache from the server.');
        }
    }

    private function setFeature(Features $features, string $name, string $value): int
    {
        $on = filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);

        if ($on === null || ! array_key_exists($name, $features->all())) {
            $this->components->error('Use features.<name> on|off, where name is one of: '.implode(', ', array_keys($features->all())));

            return self::FAILURE;
        }

        $features->set($name, $on);
        $this->components->info("{$name} is now ".($on ? 'on' : 'off').'.');

        return self::SUCCESS;
    }
}
