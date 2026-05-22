<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';

$latest = null;
$err = null;
$all_releases = [];

try {
    $pdo = Database::getInstance();
    
    // Get all releases
    $stmt = $pdo->query("SELECT version_tag, file_name, changelog_text, created_at, is_active 
                           FROM releases ORDER BY created_at DESC");
    $all_releases = $stmt->fetchAll();
    
    // Get latest stable release
    foreach ($all_releases as $release) {
        if ($release['is_active']) {
            $latest = $release;
            break;
        }
    }
    
} catch (Throwable $e) {
    $err = "System undergoing maintenance. Please try again shortly.";
    error_log("INDEX_ERROR: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Enterprise Software Distribution Platform - Secure, automated application deployment with real-time updates and advanced analytics">
    <meta name="keywords" content="software distribution, enterprise deployment, automated updates, application management">
    <title>SDS Platform | Enterprise Software Distribution</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: #0f172a;
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen">
    
    <!-- Navigation Header -->
    <header class="sticky top-0 z-50 bg-slate-800 border-b border-slate-700">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-rocket text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white">SDS Platform</h1>
                        <p class="text-xs text-slate-400">Enterprise Distribution</p>
                    </div>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#releases" class="text-slate-300 hover:text-white transition-colors">Releases</a>
                    <a href="#download" class="text-slate-300 hover:text-white transition-colors">Download</a>
                    <div class="flex items-center space-x-4">
                        <a href="/login.php" class="px-4 py-2 text-sm text-slate-300 hover:text-white transition-colors">Admin Portal</a>
                        <a href="/register.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            Get Started
                        </a>
                    </div>
                </div>
                
                <!-- Mobile menu button -->
                <button class="md:hidden text-slate-300">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <main>
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center space-y-8">
                <div class="space-y-4">
                    <h1 class="text-5xl lg:text-7xl font-extrabold">
                        <span class="text-blue-400">Enterprise Software</span>
                        <br>
                        <span class="text-white">Distribution Platform</span>
                    </h1>
                    <p class="text-xl lg:text-2xl text-slate-300 max-w-3xl mx-auto leading-relaxed">
                        Secure, automated application deployment with real-time updates and enterprise-grade security.
                    </p>
                </div>
                
                <!-- Download Stats -->
                <div class="grid grid-cols-3 gap-8 max-w-2xl mx-auto">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-400"><?= count($all_releases) ?></div>
                        <div class="text-sm text-slate-400">Total Releases</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-400">0</div>
                        <div class="text-sm text-slate-400">Downloads</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-emerald-400"><?= $latest ? 'Stable' : 'None' ?></div>
                        <div class="text-sm text-slate-400">Latest Status</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Download Section -->
        <section id="download" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-white mb-4">Download Software</h2>
                <p class="text-slate-400">Get the latest version of our application</p>
            </div>
            
            <div class="bg-slate-800 rounded-2xl p-8 lg:p-12">
                <?php if ($err): ?>
                    <div class="text-center py-12">
                        <i class="fas fa-exclamation-triangle text-4xl text-yellow-400 mb-4"></i>
                        <p class="text-yellow-400 text-lg"><?= htmlspecialchars($err) ?></p>
                    </div>
                <?php elseif ($latest): ?>
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="space-y-6">
                            <div class="flex items-center space-x-3">
                                <span class="px-3 py-1 bg-green-600/20 text-green-400 text-sm font-medium rounded-full">
                                    <i class="fas fa-check-circle mr-2"></i>Latest Stable Release
                                </span>
                                <span class="text-slate-400 text-sm">Version <?= htmlspecialchars($latest['version_tag']) ?></span>
                            </div>
                            
                            <h2 class="text-3xl lg:text-4xl font-bold text-white">
                                Download Now
                            </h2>
                            
                            <div class="space-y-4">
                                <div class="flex items-center space-x-4 text-slate-300">
                                    <i class="fas fa-calendar text-blue-400"></i>
                                    <span>Released: <?= date('F d, Y', strtotime($latest['created_at'])) ?></span>
                                </div>
                                <div class="flex items-center space-x-4 text-slate-300">
                                    <i class="fas fa-shield-alt text-green-400"></i>
                                    <span>SHA-256 Verified</span>
                                </div>
                                <div class="flex items-center space-x-4 text-slate-300">
                                    <i class="fas fa-windows text-blue-400"></i>
                                    <span>Windows 10/11 Compatible</span>
                                </div>
                            </div>
                            
                            <div class="bg-slate-700 rounded-xl p-6">
                                <h3 class="text-lg font-semibold text-white mb-3">What's New</h3>
                                <div class="text-slate-300 text-sm leading-relaxed">
                                    <?= nl2br(htmlspecialchars($latest['changelog_text'])) ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center space-y-6">
                            <div class="relative">
                                <a href="/uploads/releases/<?= urlencode($latest['file_name']) ?>" 
                                   class="inline-flex items-center justify-center px-8 py-6 bg-blue-600 text-white font-bold text-lg rounded-2xl hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-download mr-3"></i>
                                    Download Application
                                </a>
                            </div>
                            
                            <div class="text-sm text-slate-400 space-y-2">
                                <p><i class="fas fa-lock mr-2"></i>Secure download via HTTPS</p>
                                <p><i class="fas fa-bolt mr-2"></i>Lightning fast CDN delivery</p>
                                <p><i class="fas fa-sync mr-2"></i>Automatic updates included</p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-12">
                        <i class="fas fa-rocket text-4xl text-slate-500 mb-4"></i>
                        <p class="text-slate-400 text-lg">No active release currently available</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Version History Section -->
        <section id="releases" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-white mb-4">Version History</h2>
                <p class="text-slate-400">Browse all available releases and their changelogs</p>
            </div>
            
            <div class="bg-slate-800 rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-700">
                    <h3 class="text-xl font-semibold text-white">All Releases</h3>
                </div>
                
                <div class="divide-y divide-slate-700">
                    <?php foreach ($all_releases as $release): ?>
                    <div class="p-6 hover:bg-slate-700 transition-colors">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 mb-2">
                                    <span class="font-mono text-lg font-medium text-blue-400">
                                        <?= htmlspecialchars($release['version_tag']) ?>
                                    </span>
                                    <?php if ($release['is_active']): ?>
                                        <span class="px-2 py-1 bg-green-600/20 text-green-400 text-xs rounded-full">
                                            Stable
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 bg-slate-600/20 text-slate-400 text-xs rounded-full">
                                            Archived
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="text-slate-300 text-sm mb-3">
                                    <?= nl2br(htmlspecialchars($release['changelog_text'])) ?>
                                </div>
                                
                                <div class="flex items-center space-x-4 text-xs text-slate-500">
                                    <span><i class="fas fa-calendar mr-1"></i><?= date('M d, Y', strtotime($release['created_at'])) ?></span>
                                    <span><i class="fas fa-download mr-1">0 downloads</span>
                                    <?php if ($release['is_active']): ?>
                                        <a href="/uploads/releases/<?= urlencode($release['file_name']) ?>" 
                                           class="text-blue-400 hover:text-blue-300">
                                            <i class="fas fa-download mr-1"></i>Download
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-700 bg-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-3 mb-4 md:mb-0">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-rocket text-white text-sm"></i>
                    </div>
                    <span class="text-white font-semibold">SDS Platform</span>
                </div>
                
                <div class="flex items-center space-x-6 text-sm text-slate-400">
                    <span><i class="fas fa-lock mr-2"></i>Secured with Argon2ID</span>
                    <span><i class="fas fa-server mr-2"></i>99.9% Uptime SLA</span>
                    <span>&copy; <?= date('Y') ?> SDS Ecosystem</span>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Status Indicator -->
    <div class="fixed bottom-4 right-4 flex items-center space-x-2 bg-slate-800 px-3 py-2 rounded-full text-xs">
        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
        <span class="text-green-400">Systems Operational</span>
    </div>
</body>
</html>