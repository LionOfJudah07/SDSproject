<?php
declare(strict_types=1);
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth_middleware.php';
AuthMiddleware::logout();
http_response_code(200);
echo json_encode(['success' => true, 'message' => 'Logged out successfully']);