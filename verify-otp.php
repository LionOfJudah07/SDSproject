<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_middleware.php';
AuthMiddleware::init();
$uid = $_SESSION['verify_user_id'] ?? null;
if (!$uid) { header('Location: /register.php'); exit; }
$err = $_SESSION['flash_error'] ?? ''; unset($_SESSION['flash_error']);
$ok  = $_SESSION['flash_success'] ?? ''; unset($_SESSION['flash_success']);
$otp_display = $_SESSION['otp_code'] ?? ''; unset($_SESSION['otp_code']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $code = trim($_POST['otp'] ?? '');
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT id, expires_at FROM otp_codes WHERE user_id = ? AND code = ? AND used_at IS NULL AND expires_at > NOW()");
        $stmt->execute([$uid, $code]);
        $otp = $stmt->fetch();
        
        if (!$otp) throw new Exception('Invalid or expired OTP.');
        
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE otp_codes SET used_at = NOW() WHERE id = ?")->execute([$otp['id']]);
        $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([$uid]);
        $pdo->commit();
        
        unset($_SESSION['verify_user_id']);
        $_SESSION['flash_success'] = 'Account verified. Please login.';
        header('Location: /login.php'); exit;
    } catch (Exception $e) { $err = $e->getMessage(); }
}
?>
<!DOCTYPE html><html lang="en" class="dark"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Verify OTP | SDS</title><script src="https://cdn.tailwindcss.com"></script><script>tailwind.config={darkMode:'class'}</script></head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center px-4">
<div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 w-full max-w-md shadow-xl text-center">
    <h2 class="text-2xl font-bold mb-2">Verify OTP</h2>
    <p class="text-sm text-slate-400 mb-6">Enter the 6-digit code sent to your contact.</p>
    <?php if ($err): ?><div class="bg-red-900/30 text-red-400 p-3 rounded mb-4 text-sm"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <?php if ($ok): ?><div class="bg-emerald-900/30 text-emerald-400 p-3 rounded mb-4 text-sm"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
    <?php if ($otp_display): ?><div class="bg-blue-900/30 text-blue-400 p-4 rounded mb-4 text-sm"><strong>Development OTP:</strong> <?= htmlspecialchars($otp_display) ?></div><?php endif; ?>
    <form method="POST" class="space-y-4">
        <?= AuthMiddleware::csrfField() ?>
        <input type="text" name="otp" maxlength="6" pattern="[0-9]{6}" placeholder="000000" required class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 text-center text-2xl tracking-widest focus:ring-2 focus:ring-blue-500 outline-none">
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-2 rounded-lg transition">Verify</button>
    </form>
</div></body></html>