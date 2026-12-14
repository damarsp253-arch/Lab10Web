<?php
/** Autentikasi berbasis session dan token CSRF. Panggil setelah session_start(). */
class Auth
{
    public static function check()
    {
        return isset($_SESSION['user']);
    }

    public static function attempt(Database $db, $username, $password)
    {
        $user = $db->one('SELECT id, username, password_hash FROM users WHERE username = ?', 's', [$username]);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        session_regenerate_id(true); // cegah session fixation
        $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username']];
        unset($_SESSION['csrf']);
        return true;
    }

    public static function logout()
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function token()
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function validToken($token)
    {
        return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
    }
}
