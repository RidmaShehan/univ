<?php
/**
 * Role Middleware
 * 
 * Checks user role permissions
 */

namespace App\Middlewares;

class RoleMiddleware
{
    public static function handle($allowedRoles = [])
    {
        if (!isset($_SESSION['user_role'])) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        if (!empty($allowedRoles) && !in_array($_SESSION['user_role'], $allowedRoles)) {
            http_response_code(403);
            die("Access Denied. You don't have permission to access this resource.");
        }
    }

    public static function admin()
    {
        self::handle(['admin']);
    }

    public static function editor()
    {
        self::handle(['admin', 'editor']);
    }
}

