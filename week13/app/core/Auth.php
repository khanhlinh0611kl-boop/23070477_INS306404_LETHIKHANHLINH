<?php
declare(strict_types=1);

class Auth {
    private static ?UserModel $users = null;

    public static function configure(UserModel $users): void { self::$users = $users; }

    public static function check(): bool { return !empty($_SESSION['user_id']); }

    public static function user(): ?array {
        if (!self::check()) return null;
        return self::$users?->findById((int)$_SESSION['user_id']);
    }

    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
    }

    public static function rememberMe(int $userId): void {
        $token = bin2hex(random_bytes(32));
        self::$users?->setRememberToken($userId, hash('sha256', $token));
        self::setCookie($token, time() + 86400 * 30);
    }

    public static function validateRememberMe(): void {
        if (self::check() || empty($_COOKIE['remember_me']) || !self::$users) return;
        $raw = (string)$_COOKIE['remember_me'];
        if (!preg_match('/^[a-f0-9]{64}$/', $raw)) { self::clearCookie(); return; }
        $user = self::$users->findByRememberHash(hash('sha256', $raw));
        if (!$user) { self::clearCookie(); return; }
        self::login($user);
        // Rotate the token after every successful automatic login.
        self::rememberMe((int)$user['id']);
    }

    public static function logout(): void {
        if (self::check()) self::$users?->clearRememberToken((int)$_SESSION['user_id']);
        self::clearCookie();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', ['expires'=>time()-42000,'path'=>$p['path'] ?: '/',
                'domain'=>$p['domain'] ?? '', 'secure'=>(bool)$p['secure'],
                'httponly'=>true, 'samesite'=>'Lax']);
        }
        session_destroy();
    }

    private static function setCookie(string $value, int $expires): void {
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        setcookie('remember_me', $value, ['expires'=>$expires,'path'=>'/','secure'=>$secure,
            'httponly'=>true,'samesite'=>'Lax']);
    }

    private static function clearCookie(): void {
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        setcookie('remember_me', '', ['expires'=>time()-3600,'path'=>'/','secure'=>$secure,
            'httponly'=>true,'samesite'=>'Lax']);
        unset($_COOKIE['remember_me']);
    }
}
