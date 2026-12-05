<?php

use App\App\VerifyCsrfToken;

return [
    'app' =>  [
        'miration' => 'migrations',
        'view_extension' => 'view.php',
        'debug' => true,
    ],
    'database' => [
        'driver' => 'sqlite',
        'database' => database_path('database.sqlite'),
        'host' => 'localhost',
        'username' => 'root',
        'password' => 'password',
        'charset' => 'utf8',
        'collation' => 'utf8_unicode_ci',
        'prefix' => '',
    ],
    'middleware' => [
        VerifyCsrfToken::class
    ],
    'commands' => [],
];
