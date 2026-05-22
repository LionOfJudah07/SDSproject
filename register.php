<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_middleware.php';
require_once __DIR__ . '/includes/mailer.php';
AuthMiddleware::init();
$err = $_SESSION['flash_error'] ?? ''; unset($_SESSION['flash_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
            throw new Exception('Invalid email or weak password (min 8 chars).');
        }
        
        $pdo = Database::getInstance();
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (:e, :h)");
        $stmt->execute([':e' => $email, ':h' => password_hash($pass, PASSWORD_ARGON2ID)]);
        $uid = (int)$pdo->lastInsertId();
        
        $code = str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $pdo->prepare("INSERT INTO otp_codes (user_id, code, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))")
             ->execute([$uid, $code]);
        $pdo->commit();

        // 📧 DISPATCH OTP EMAIL
        if (!Mailer::sendOTP($email, $code)) {
            error_log("OTP_EMAIL_DISPATCH_FAILED for user_id: {$uid}, email: {$email}");
            // Graceful fallback: don't break flow, but flag for admin review if needed
        }
        
        $_SESSION['verify_user_id'] = $uid;
        $_SESSION['otp_code'] = $code; // Store OTP for development fallback
        $_SESSION['flash_success'] = 'Account created. Your OTP code is: ' . $code . ' (Development Mode)';
        header('Location: /verify-otp.php'); 
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        $err = ($e->getCode() === '23000') ? 'Email already registered.' : 'Registration failed.';
    } catch (Exception $e) { 
        $err = $e->getMessage(); 
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create your SDS Platform account - Enterprise software distribution">
    <title>Create Account | SDS Platform</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        accent: '#6366f1'
                    }
                }
            }
        }
    </script>
                            
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 50%, #1e293b 100%);
            background-size: 200% 200%;
            animation: gradient 20s ease infinite;
        }
        
        .glass-effect {
            background: rgba(30, 41, 59, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(71, 85, 105, 0.2);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #2563eb 0%, #6366f1 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        @keyframes gradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
    </style>
</head>
<body class="gradient-bg text-slate-100 min-h-screen flex items-center justify-center px-4">
    
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-600/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-indigo-600/5 rounded-full blur-3xl"></div>
    </div>
    
    <!-- Main Container -->
    <div class="relative z-10 w-full max-w-md">
        <!-- Logo Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl shadow-xl mb-4">
                <i class="fas fa-rocket text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white mb-2">SDS Platform</h1>
            <p class="text-slate-400">Create your enterprise account</p>
        </div>
        
        <!-- Registration Form -->
        <div class="glass-effect rounded-2xl p-8 shadow-2xl">
            <?php if ($err): ?>
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-400 mr-3"></i>
                        <span class="text-red-400 text-sm"><?= htmlspecialchars($err) ?></span>
                    </div>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-6">
                <?= AuthMiddleware::csrfField() ?>
                
                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-300">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-slate-400"></i>
                        </div>
                        <input type="email" 
                               name="email" 
                               placeholder="your@email.com" 
                               required 
                               class="w-full bg-slate-800/50 border border-slate-600/30 rounded-lg pl-10 pr-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all">
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-300">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-slate-400"></i>
                        </div>
                        <input type="password" 
                               name="password" 
                               placeholder="••••••••" 
                               required 
                               minlength="8"
                               class="w-full bg-slate-800/50 border border-slate-600/30 rounded-lg pl-10 pr-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all">
                    </div>
                    <p class="text-xs text-slate-400">Minimum 8 characters</p>
                </div>
                
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 transform hover:scale-[1.01] transition-all duration-200 shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i>
                    Create Account
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-slate-400 text-sm">
                    Already have an account? 
                    <a href="/login.php" class="text-gradient font-medium hover:underline">Sign In</a>
                </p>
            </div>
        </div>
        
        <!-- Security Notice -->
        <div class="mt-6 text-center">
            <div class="inline-flex items-center text-xs text-slate-500">
                <i class="fas fa-shield-alt mr-2 text-green-400"></i>
                Secured with enterprise-grade encryption
            </div>
        </div>
    </div>
</body>
</html>