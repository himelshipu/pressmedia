<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Setting;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Cached access to the settings table. Known keys, with their defaults and
 * rules, are listed in config('pressmedia.settings').
 */
class Settings
{
    private const CACHE_KEY = 'settings.all';

    /** @var array<string, mixed>|null */
    private ?array $loaded = null;

    /**
     * The stored value, else the given default, else the configured default.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default ?? $this->definition($key)['default'] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        Setting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'is_system' => $this->isSystem($key)],
        );
    }

    public function isSystem(string $key): bool
    {
        return (bool) ($this->definition($key)['system'] ?? false);
    }

    /**
     * Settings the newsroom's own Admin may see. System settings are left out.
     *
     * @return array<string, mixed>
     */
    public function forAdmin(): array
    {
        return Setting::query()->where('is_system', false)->get()
            ->mapWithKeys(fn (Setting $setting) => [$setting->key => $setting->value])
            ->all();
    }

    public function flush(): void
    {
        $this->loaded = null;

        if (! Cache::forget(self::CACHE_KEY) && Cache::has(self::CACHE_KEY)) {
            Log::warning('Settings cache could not be cleared. Check the permissions of the cache folder.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        if ($this->loaded !== null) {
            return $this->loaded;
        }

        $cached = Cache::get(self::CACHE_KEY);

        if (is_array($cached)) {
            return $this->loaded = $cached;
        }

        try {
            $values = Setting::query()->get(['key', 'value'])
                ->mapWithKeys(fn (Setting $setting) => [$setting->key => $setting->value])
                ->all();
        } catch (QueryException) {
            // Before installation there is no table. Use defaults and cache nothing.
            return [];
        }

        Cache::forever(self::CACHE_KEY, $values);

        return $this->loaded = $values;
    }

    /**
     * @return array{system?: bool, default?: mixed, rules?: list<string>}
     */
    private function definition(string $key): array
    {
        /** @var array<string, array{system?: bool, default?: mixed, rules?: list<string>}> $definitions */
        $definitions = config('pressmedia.settings', []);

        return $definitions[$key] ?? [];
    }
}
