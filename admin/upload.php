<?php
declare(strict_types=1);
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
AuthMiddleware::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error' => 'Method Not Allowed']); exit; }

try {
    if (empty($_FILES['release_file']) || $_FILES['release_file']['error'] !== UPLOAD_ERR_OK) throw new Exception('Invalid file upload.');
    
    $file = $_FILES['release_file'];
    $allowed = ['application/x-msdownload', 'application/octet-stream', 'application/x-executable', 'application/zip'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed, true)) throw new Exception('Invalid file type. Only .exe/.msi/.zip allowed.');

    $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
    $dest = __DIR__ . '/../uploads/releases/' . $safeName;
    if (!move_uploaded_file($file['tmp_name'], $dest)) throw new Exception('Failed to save file.');

    $ver  = trim($_POST['version_tag'] ?? '');
    $log  = trim($_POST['changelog'] ?? '');
    $pdo  = Database::getInstance();
    $pdo->beginTransaction();
    
    // Deactivate all previous releases
    $pdo->query("UPDATE releases SET is_active = 0 WHERE is_active = 1");
    
    $stmt = $pdo->prepare("INSERT INTO releases (version_tag, file_name, changelog_text, is_active) VALUES (?, ?, ?, 1)");
    $stmt->execute([$ver, $safeName, $log]);
    $pdo->commit();

    http_response_code(201);
    echo json_encode(['success' => true, 'message' => 'Release published successfully.']);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
}