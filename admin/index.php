<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
AuthMiddleware::requireAdmin();

$pdo = Database::getInstance();

// Get dashboard stats
$stats = [
    'releases' => $pdo->query("SELECT COUNT(*) FROM releases")->fetchColumn(),
    'active_releases' => $pdo->query("SELECT COUNT(*) FROM releases WHERE is_active = 1")->fetchColumn(),
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'active_users' => $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn(),
    'pending_users' => $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetchColumn()
];

// Get recent releases with download stats
$releases = $pdo->query("
    SELECT r.*, 
           (SELECT COUNT(*) FROM download_logs WHERE release_id = r.id) as downloads
    FROM releases r 
    ORDER BY r.created_at DESC 
    LIMIT 50
")->fetchAll();

// Get recent activity
$recent_activity = $pdo->query("
    SELECT 'release' as type, version_tag as title, created_at, file_name as details
    FROM releases 
    UNION ALL
    SELECT 'user' as type, email as title, created_at, status as details
    FROM users 
    ORDER BY created_at DESC 
    LIMIT 10
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SDS Platform Admin Dashboard - Enterprise software distribution management">
    <title>Admin Dashboard | SDS Platform</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        accent: '#6366f1',
                        success: '#059669',
                        warning: '#d97706',
                        danger: '#dc2626'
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
<body class="gradient-bg text-slate-100 min-h-screen">
    
    <!-- Header -->
    <header class="glass-effect border-b border-slate-700/30 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center">
                        <i class="fas fa-rocket text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white">Admin Dashboard</h1>
                        <p class="text-xs text-slate-400">SDS Platform Management</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center space-x-2 text-sm text-slate-400">
                        <i class="fas fa-user-circle"></i>
                        <span>Admin</span>
                    </div>
                    <form action="/api/logout.php" method="POST" class="inline">
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?? '' ?>">
                        <button type="submit" class="px-4 py-2 bg-red-500/20 text-red-400 border border-red-500/30 rounded-lg hover:bg-red-500/30 transition-all text-sm">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div class="glass-effect rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Total Releases</p>
                        <p class="text-2xl font-bold text-white"><?= $stats['releases'] ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-600/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-box text-blue-400"></i>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Active Releases</p>
                        <p class="text-2xl font-bold text-success"><?= $stats['active_releases'] ?></p>
                    </div>
                    <div class="w-12 h-12 bg-emerald-600/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-emerald-400"></i>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Total Users</p>
                        <p class="text-2xl font-bold text-white"><?= $stats['users'] ?></p>
                    </div>
                    <div class="w-12 h-12 bg-indigo-600/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-indigo-400"></i>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Active Users</p>
                        <p class="text-2xl font-bold text-success"><?= $stats['active_users'] ?></p>
                    </div>
                    <div class="w-12 h-12 bg-emerald-600/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-user-check text-emerald-400"></i>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Pending Users</p>
                        <p class="text-2xl font-bold text-warning"><?= $stats['pending_users'] ?></p>
                    </div>
                    <div class="w-12 h-12 bg-amber-600/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-amber-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Upload Release -->
            <div class="lg:col-span-2">
                <div class="glass-effect rounded-xl p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-white">Publish New Release</h2>
                        <span class="px-3 py-1 bg-blue-600/10 text-blue-400 text-sm rounded-full border border-blue-600/20">
                            <i class="fas fa-upload mr-2"></i>Upload
                        </span>
                    </div>
                    
                    <form id="uploadForm" class="space-y-6">
                        <?= AuthMiddleware::csrfField() ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-slate-300">Version Tag</label>
                                <input type="text" 
                                       name="version_tag" 
                                       placeholder="v2.1.0" 
                                       required 
                                       pattern="^v?\d+\.\d+\.\d+$"
                                       class="w-full bg-slate-800/50 border border-slate-600/30 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50">
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-slate-300">Release File</label>
                                <input type="file" 
                                       name="release_file" 
                                       accept=".exe,.msi,.zip" 
                                       required 
                                       class="w-full bg-slate-800/50 border border-slate-600/30 rounded-lg px-4 py-3 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary/20 file:text-primary hover:file:bg-primary/30 cursor-pointer">
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-slate-300">Changelog</label>
                            <textarea name="changelog" 
                                      placeholder="Describe what's new in this release..." 
                                      required 
                                      rows="4"
                                      class="w-full bg-slate-800/50 border border-slate-600/30 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50 resize-none"></textarea>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div id="uploadMsg" class="text-sm text-slate-400"></div>
                            <button type="submit" 
                                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-blue-800 transform hover:scale-[1.01] transition-all duration-200 shadow-lg">
                                <i class="fas fa-rocket mr-2"></i>
                                Publish Release
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="space-y-6">
                <div class="glass-effect rounded-xl p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-white">Recent Activity</h2>
                        <span class="px-3 py-1 bg-indigo-600/10 text-indigo-400 text-sm rounded-full border border-indigo-600/20">
                            <i class="fas fa-history mr-2"></i>Live
                        </span>
                    </div>
                    
                    <div class="space-y-4">
                        <?php foreach ($recent_activity as $activity): ?>
                        <div class="flex items-start space-x-3 p-3 bg-slate-800/30 rounded-lg">
                            <div class="w-8 h-8 bg-<?= $activity['type'] === 'release' ? 'blue-600' : 'indigo-600' ?>/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-<?= $activity['type'] === 'release' ? 'box' : 'user' ?> text-<?= $activity['type'] === 'release' ? 'blue-400' : 'indigo-400' ?> text-sm"></i>
                            <div class="w-8 h-8 bg-<?= $activity['type'] === 'release' ? 'primary' : 'accent' ?>/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-<?= $activity['type'] === 'release' ? 'box' : 'user' ?> text-<?= $activity['type'] === 'release' ? 'primary' : 'accent' ?> text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-white truncate"><?= htmlspecialchars($activity['title']) ?></p>
                                <p class="text-xs text-slate-400 truncate"><?= htmlspecialchars($activity['details']) ?></p>
                                <p class="text-xs text-slate-500 mt-1"><?= date('M d, H:i', strtotime($activity['created_at'])) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Releases Table -->
        <div class="mt-8 glass-effect rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-700/30">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-white">Release Registry</h2>
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        <span class="text-sm text-slate-400">Live</span>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-300">
                    <thead class="bg-slate-800/50 text-slate-300 uppercase text-xs border-b border-slate-700/30">
                        <tr>
                            <th class="px-6 py-4 font-medium">Version</th>
                            <th class="px-6 py-4 font-medium">File Name</th>
                            <th class="px-6 py-4 font-medium">Downloads</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium">Release Date</th>
                            <th class="px-6 py-4 font-medium text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/30">
                        <?php foreach ($releases as $release): ?>
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-mono text-primary font-medium"><?= htmlspecialchars($release['version_tag']) ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-slate-300"><?= htmlspecialchars($release['file_name']) ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-download text-slate-400 text-xs"></i>
                                    <span class="text-slate-300"><?= $release['downloads'] ?? 0 ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                    <?= $release['is_active'] 
                                        ? 'bg-success/20 text-success border border-success/30' 
                                        : 'bg-slate-700/50 text-slate-400 border border-slate-600/30' ?>">
                                    <span class="w-1.5 h-1.5 rounded-full mr-2 
                                        <?= $release['is_active'] ? 'bg-success' : 'bg-slate-400' ?>"></span>
                                    <?= $release['is_active'] ? 'Active' : 'Archived' ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-300">
                                <?= date('M d, Y', strtotime($release['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <?php if ($release['is_active']): ?>
                                        <a href="/uploads/releases/<?= urlencode($release['file_name']) ?>" 
                                           class="p-2 bg-primary/20 text-primary rounded-lg hover:bg-primary/30 transition-colors"
                                           title="Download">
                                            <i class="fas fa-download text-sm"></i>
                                        </a>
                                    <?php endif; ?>
                                    <button class="p-2 bg-slate-700/50 text-slate-400 rounded-lg hover:bg-slate-700 transition-colors"
                                            title="View Details">
                                        <i class="fas fa-eye text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
    document.getElementById('uploadForm').addEventListener('submit', async e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        const msg = document.getElementById('uploadMsg');
        const submitBtn = e.target.querySelector('button[type="submit"]');
        
        // Show loading state
        msg.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading release...';
        msg.className = 'text-sm text-primary';
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
        
        try {
            const res = await fetch('/admin/upload.php', {
                method: 'POST',
                body: fd
            });
            
            const data = await res.json();
            
            if (!res.ok) {
                throw new Error(data.error || 'Upload failed');
            }
            
            msg.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Release published successfully!';
            msg.className = 'text-sm text-success';
            
            setTimeout(() => {
                location.reload();
            }, 1500);
            
        } catch (err) {
            msg.innerHTML = `<i class="fas fa-exclamation-triangle mr-2"></i>${err.message}`;
            msg.className = 'text-sm text-danger';
            
            // Reset button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-rocket mr-2"></i>Publish Release';
        }
    });
    
    // Auto-refresh activity feed every 30 seconds
    setInterval(() => {
        // Could implement WebSocket or AJAX polling here
    }, 30000);
    </script>
</body>
</html>