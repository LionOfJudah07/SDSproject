<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

final class AuthMiddleware {
    public static function init(): void {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
            session_start([
                'cookie_samesite' => 'Strict',
                'sid_bits_per_character' => 6
            ]);
        }
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
            self::logout();
        }
        $_SESSION['last_activity'] = time();
    }

    public static function requireAdmin(): void {
        self::init();
        if (empty($_SESSION['admin_id']) || $_SESSION['user_status'] !== 'active') {
            self::abort(401, 'Unauthorized. Please log in.');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $client = $_POST['csrf'] ?? '';
            $server = $_SESSION['csrf'] ?? '';
            if (!hash_equals($server, $client)) self::abort(403, 'Invalid CSRF token.');
        }
    }

    public static function csrfField(): string {
        if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return '<input type="hidden" name="csrf" value="' . htmlspecialchars($_SESSION['csrf']) . '">';
    }

    public static function logout(): void {
        session_unset();
        session_destroy();
    }

    private static function abort(int $code, string $msg): void {
        $isJson = stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'json') !== false || !empty($_SERVER['HTTP_X_API']);
        if ($isJson) {
            http_response_code($code);
            header('Content-Type: application/json');
            echo json_encode(['error' => $msg], JSON_THROW_ON_ERROR);
        } else {
            $_SESSION['flash_error'] = $msg;
            header('Location: /login.php');
        }
        exit;
    }
}