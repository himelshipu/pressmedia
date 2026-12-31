<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\Installer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class InstallSite extends Command
{
    protected $signature = 'site:install
        {--site-name= : Name of the news site}
        {--superadmin-name= : Service provider account name}
        {--superadmin-email= : Service provider account email}
        {--superadmin-password= : Asked for when left out (safer)}
        {--admin-name= : Newsroom admin name}
        {--admin-email= : Newsroom admin email}
        {--admin-password= : Asked for when left out (safer)}';

    protected $description = 'Set up a new site: tables, first accounts and default content';

    public function handle(Installer $installer): int
    {
        if (($error = $installer->databaseError()) !== null) {
            $this->components->error('Cannot connect to the database. Check the DB_* lines in .env.');
            $this->line($error);

            return self::FAILURE;
        }

        if ($installer->isInstalled()) {
            $this->components->error('This site is already installed.');

            return self::FAILURE;
        }

        $data = [
            'site_name' => $this->value('site-name', 'Site name'),
            'superadmin_name' => $this->value('superadmin-name', 'Superadmin name'),
            'superadmin_email' => $this->value('superadmin-email', 'Superadmin email'),
            'superadmin_password' => $this->value('superadmin-password', 'Superadmin password', secret: true),
            'admin_name' => $this->value('admin-name', 'Admin name'),
            'admin_email' => $this->value('admin-email', 'Admin email'),
            'admin_password' => $this->value('admin-password', 'Admin password', secret: true),
        ];

        $validator = Validator::make($data, Installer::rules());

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->components->error($message);
            }

            return self::FAILURE;
        }

        $installer->install($data);

        $this->components->info('Site installed. Sign in at '.route('login'));

        return self::SUCCESS;
    }

    private function value(string $option, string $question, bool $secret = false): string
    {
        $given = $this->option($option);

        if (is_string($given) && $given !== '') {
            return $given;
        }

        return (string) ($secret ? $this->secret($question) : $this->ask($question));
    }
}
