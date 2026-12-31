<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\DefaultCategoriesSeeder;
use Database\Seeders\DefaultHomeSectionsSeeder;
use Database\Seeders\DefaultPagesSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;
use RuntimeException;
use Throwable;

/**
 * First-time setup, shared by `php artisan site:install` and /install.
 */
class Installer
{
    public function __construct(private readonly Settings $settings)
    {
    }

    /**
     * True once a site has been set up. Either the lock file or a Superadmin in
     * the database is enough, so losing one does not reopen the installer.
     */
    public function isInstalled(): bool
    {
        if (is_file($this->lockFile())) {
            return true;
        }

        if ($this->databaseError() !== null) {
            return false;
        }

        return Schema::hasTable('users')
            && User::query()->withoutGlobalScopes()->where('role', Role::Superadmin)->exists();
    }

    public function databaseError(): ?string
    {
        try {
            DB::connection()->getPdo();

            return null;
        } catch (Throwable $exception) {
            report($exception);

            return $exception->getMessage();
        }
    }

    /**
     * @return array<string, list<mixed>>
     */
    public static function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:100'],
            'superadmin_name' => ['required', 'string', 'max:100'],
            'superadmin_email' => ['required', 'string', 'email', 'max:255'],
            'superadmin_password' => ['required', 'string', Password::defaults()],
            'admin_name' => ['required', 'string', 'max:100'],
            'admin_email' => ['required', 'string', 'email', 'max:255', 'different:superadmin_email'],
            'admin_password' => ['required', 'string', Password::defaults()],
        ];
    }

    /**
     * Create the tables, the first two accounts and the starting content.
     *
     * @param  array<string, string>  $data  Validated against rules().
     */
    public function install(array $data): void
    {
        Cache::lock('site-install', 120)->block(5, function () use ($data): void {
            $this->ensureNotInstalled();

            Artisan::call('migrate', ['--force' => true]);

            DB::transaction(function () use ($data): void {
                $this->createAccount($data['superadmin_name'], $data['superadmin_email'], $data['superadmin_password'], Role::Superadmin);
                $this->createAccount($data['admin_name'], $data['admin_email'], $data['admin_password'], Role::Admin);

                app(DefaultCategoriesSeeder::class)->run();

                app(DefaultPagesSeeder::class)->run();
                app(DefaultHomeSectionsSeeder::class)->run();

                $this->settings->set('site_name', $data['site_name']);

                foreach (['home_layout', 'header_style', 'theme_color'] as $key) {
                    $this->settings->set($key, config("pressmedia.settings.{$key}.default"));
                }

                $this->settings->set('features', config('pressmedia.features'));
                $this->settings->set('installed_at', now()->toIso8601String());
            });

            // Anything cached while the transaction was open may be incomplete.
            $this->settings->flush();

            $this->lock();
            $this->linkStorage();
        });
    }

    private function ensureNotInstalled(): void
    {
        if ($this->isInstalled()) {
            throw new RuntimeException('This site is already installed.');
        }
    }

    private function createAccount(string $name, string $email, string $password, Role $role): void
    {
        $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
        $user->forceFill(['role' => $role])->save();
    }

    private function lockFile(): string
    {
        return (string) config('pressmedia.install_lock');
    }

    private function lock(): void
    {
        File::ensureDirectoryExists(dirname($this->lockFile()));
        File::put($this->lockFile(), now()->toIso8601String()."\n");
    }

    private function linkStorage(): void
    {
        try {
            Artisan::call('storage:link');
        } catch (Throwable $exception) {
            // Some shared hosts forbid symlinks; the site is still installed.
            report($exception);
        }
    }
}
