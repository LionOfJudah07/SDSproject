<?php
declare(strict_types=1);
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

$raw = trim($_POST['current_version'] ?? $_GET['current_version'] ?? file_get_contents('php://input') ?: '');
if (json_validate($raw)) $raw = json_decode($raw, true)['current_version'] ?? '';
$current = ltrim(strtolower(trim($raw)), 'v');

if (!preg_match('/^\d+\.\d+\.\d+(\.\d+)?$/', $current)) {
    http_response_code(400); echo json_encode(['error' => 'Invalid version format']); exit;
}

try {
    $pdo = Database::getInstance();
    $stmt = $pdo->prepare("SELECT version_tag, file_name, changelog_text FROM releases WHERE is_active = 1 ORDER BY created_at DESC LIMIT 1");
    $stmt->execute();
    $latest = $stmt->fetch();
    if (!$latest) { http_response_code(404); echo json_encode(['update_available' => false, 'message' => 'No release channel']); exit; }

    $latestClean = ltrim(strtolower($latest['version_tag']), 'v');
    $hasUpdate = version_compare($latestClean, $current, '>');
    $proto = isset($_SERVER['HTTPS']) ? 'https' : 'http';
    $host  = $_SERVER['HTTP_HOST'] ?: 'localhost';

    http_response_code(200);
    echo json_encode([
        'update_available' => $hasUpdate,
        'latest_version'   => $latest['version_tag'],
        'download_url'     => $hasUpdate ? "{$proto}://{$host}/uploads/releases/" . urlencode($latest['file_name']) : null,
        'changelog'        => $hasUpdate ? $latest['changelog_text'] : null
    ], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500); echo json_encode(['error' => 'Update service unavailable']);
}