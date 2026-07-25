<?php
/**
 * IGA — Database connection (MySQL: ikigugu-IGA)
 */
declare(strict_types=1);

return [
    'host'     => getenv('IGA_DB_HOST') ?: '127.0.0.1',
    'port'     => getenv('IGA_DB_PORT') ?: '3306',
    'dbname'   => getenv('IGA_DB_NAME') ?: 'ikigugu-IGA',
    'username' => getenv('IGA_DB_USER') ?: 'root',
    'password' => getenv('IGA_DB_PASS') !== false ? getenv('IGA_DB_PASS') : '',
    'charset'  => 'utf8mb4',
];
