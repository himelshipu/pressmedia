<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Never seeds accounts: a seeded account with a known password on a live site
 * would be a back door. Accounts come from the installer.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
    }
}
