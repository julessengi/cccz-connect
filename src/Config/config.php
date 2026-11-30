<?php
return [
    'app_name' => 'CZoo v0.2',
    'app_env' => 'development',
    'base_url' => '/',
    'db' => [
        'host' => getenv('CCZ_DB_HOST') ?: '127.0.0.1',
        'name' => getenv('CCZ_DB_NAME') ?: 'cccz_connect',
        'user' => getenv('CCZ_DB_USER') ?: 'root',
        'pass' => getenv('CCZ_DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
];