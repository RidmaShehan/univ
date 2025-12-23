<?php
/**
 * Authentication Middleware
 * 
 * Checks if user is authenticated
 */

namespace App\Middlewares;

class AuthMiddleware
{
    public static function handle()
    {
        if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }
    }

    public static function guest()
    {
        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/dashboard");
            exit;
        }
    }
}

