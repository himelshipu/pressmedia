<?php

declare(strict_types=1);

return [
    'title' => 'Set up your news site',
    'intro' => 'This runs once. Afterwards the page is closed for good.',
    'database_error' => 'Cannot connect to the database. Check the DB_* lines in the .env file, then reload this page.',
    'site' => 'Site',
    'site_name' => 'Site name',
    'admin' => [
        'title' => 'Admin account',
        'help' => 'For the owner or publisher of the news site.',
    ],
    'superadmin' => [
        'title' => 'Service provider account',
        'help' => 'The hidden system account used for maintenance and support.',
    ],
    'name' => 'Name',
    'email' => 'Email',
    'password' => 'Password',
    'password_confirmation' => 'Repeat password',
    'submit' => 'Install',
    'working' => 'Installing…',
    'done' => 'Installation complete. Sign in to continue.',
];
