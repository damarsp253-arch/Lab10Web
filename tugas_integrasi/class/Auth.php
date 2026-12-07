<?php
/**
 * Class Auth memusatkan pemeriksaan status login dan role.
 * Mengasumsikan session sudah dimulai oleh index.php.
 */
class Auth
{
    public static function check()
    {
        return isset($_SESSION['user']);
    }

    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isAdmin()
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION['user']['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('403 - Anda tidak memiliki hak akses.');
        }
    }
}
