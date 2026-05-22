<?php
declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../logs/php_errors.log');

// Auto-create required directories
foreach ([__DIR__ . '/../uploads/releases', __DIR__ . '/../logs'] as $dir) {
    if (!is_dir($dir)) mkdir($dir, 0750, true);
}

// Timezone & Headers
date_default_timezone_set('UTC');
header_remove('X-Powered-By');