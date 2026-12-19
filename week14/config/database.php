<?php
// Update these values to match your local MySQL/XAMPP configuration.
// For deployment, use environment variables and never commit real credentials.
return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'dbname' => getenv('DB_NAME') ?: 'product_management',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: '',
    'charset' => 'utf8mb4',
];
