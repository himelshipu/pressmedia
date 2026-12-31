<?php

declare(strict_types=1);

namespace App\Support\Modules;

/**
 * Finds <path>/<Name>/<Name>ServiceProvider.php.
 */
class ModuleLoader
{
    /**
     * @return list<class-string<ModuleServiceProvider>>
     */
    public static function providers(string $path, string $namespace): array
    {
        $providers = [];

        foreach (glob($path.'/*', GLOB_ONLYDIR) ?: [] as $directory) {
            $name = basename($directory);
            $class = "{$namespace}\\{$name}\\{$name}ServiceProvider";

            if (class_exists($class) && is_subclass_of($class, ModuleServiceProvider::class)) {
                $providers[] = $class;
            }
        }

        return $providers;
    }
}
