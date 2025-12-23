<?php
/**
 * Database Configuration
 * 
 * PDO database connection settings
 */

return [
    'host' => 'localhost',
    'dbname' => 'mentor_admin',
    'username' => 'root',
    'password' => 'ridmA@16',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]   
];

