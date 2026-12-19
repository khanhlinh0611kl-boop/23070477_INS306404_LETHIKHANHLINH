<?php
declare(strict_types=1);

final class Csrf {
    public static function token(): string {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    public static function validate(?string $token): bool {
        $known = $_SESSION['csrf_token'] ?? '';
        return is_string($token) && is_string($known) && $known !== '' && hash_equals($known, $token);
    }
    public static function verifyPost(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !self::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('403 Forbidden: CSRF token không hợp lệ. Vui lòng tải lại trang.');
        }
    }
}
