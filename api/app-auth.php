<?php
declare(strict_types=1);
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
AuthMiddleware::init();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error' => 'Method Not Allowed']); exit; }
$input = json_decode(file_get_contents('php://input'), true) ?: [];
$email = trim($input['email'] ?? '');
$pass  = $input['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($pass)) {
    http_response_code(400); echo json_encode(['error' => 'Valid credentials required']); exit;
}

try {
    $pdo = Database::getInstance();
    $stmt = $pdo->prepare("SELECT id, password_hash, status FROM users WHERE email = :e");
    $stmt->execute([':e' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($pass, $user['password_hash'])) {
        http_response_code(401); echo json_encode(['error' => 'Invalid credentials']); exit;
    }
    if ($user['status'] === 'banned') { http_response_code(403); echo json_encode(['error' => 'Account suspended']); exit; }
    if ($user['status'] === 'pending') { http_response_code(403); echo json_encode(['error' => 'Pending verification']); exit; }

    session_regenerate_id(true);
    $_SESSION['admin_id']     = $user['id'];
    $_SESSION['user_status']  = $user['status'];
    $_SESSION['last_activity'] = time();

    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Authenticated', 'session' => session_id()]);
} catch (Throwable $e) {
    http_response_code(500); echo json_encode(['error' => 'Auth service unavailable']);
}