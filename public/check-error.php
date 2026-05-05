<?php
/**
 * Diagnostic Script - Check for 500 Errors
 * IMPORTANT: Delete this file after use!
 */

// Security check
$secret = 'dejavote2026'; // Change this!
if (!isset($_GET['key']) || $_GET['key'] !== $secret) {
    die('Unauthorized');
}

echo "<h1>DEJAVOTE Error Diagnostic</h1>";
echo "<pre>";

// 1. Check PHP version
echo "=== PHP VERSION ===\n";
echo "PHP Version: " . phpversion() . "\n\n";

// 2. Check Laravel installation
echo "=== LARAVEL CHECK ===\n";
$basePath = dirname(__DIR__);
$artisan = $basePath . '/artisan';
if (file_exists($artisan)) {
    echo "✓ Artisan file exists\n";
} else {
    echo "✗ Artisan file NOT found\n";
}

// 3. Check .env file
$envFile = $basePath . '/.env';
if (file_exists($envFile)) {
    echo "✓ .env file exists\n";
} else {
    echo "✗ .env file NOT found\n";
}

// 4. Check bootstrap/cache
echo "\n=== CACHE FILES ===\n";
$cacheDir = $basePath . '/bootstrap/cache';
$cacheFiles = ['config.php', 'routes.php', 'services.php', 'packages.php'];
foreach ($cacheFiles as $file) {
    $path = $cacheDir . '/' . $file;
    if (file_exists($path)) {
        echo "✓ $file exists (size: " . filesize($path) . " bytes)\n";
    } else {
        echo "✗ $file not found\n";
    }
}

// 5. Check storage permissions
echo "\n=== STORAGE PERMISSIONS ===\n";
$storageDirs = [
    'storage/logs',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'bootstrap/cache'
];
foreach ($storageDirs as $dir) {
    $path = $basePath . '/' . $dir;
    if (is_dir($path)) {
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        $writable = is_writable($path) ? '✓' : '✗';
        echo "$writable $dir (permissions: $perms)\n";
    } else {
        echo "✗ $dir NOT found\n";
    }
}

// 6. Check recent Laravel logs
echo "\n=== RECENT LARAVEL ERRORS ===\n";
$logFile = $basePath . '/storage/logs/laravel.log';
if (file_exists($logFile)) {
    echo "Log file size: " . filesize($logFile) . " bytes\n";
    echo "Last modified: " . date('Y-m-d H:i:s', filemtime($logFile)) . "\n\n";
    
    // Get last 50 lines
    $lines = file($logFile);
    $lastLines = array_slice($lines, -50);
    
    // Filter for errors
    $errors = array_filter($lastLines, function($line) {
        return stripos($line, 'ERROR') !== false || 
               stripos($line, 'Exception') !== false ||
               stripos($line, 'CRITICAL') !== false;
    });
    
    if (count($errors) > 0) {
        echo "Recent errors found:\n";
        echo "---\n";
        foreach ($errors as $error) {
            echo $error;
        }
    } else {
        echo "No recent errors in last 50 lines\n";
    }
} else {
    echo "✗ Laravel log file not found\n";
}

// 7. Check database connection
echo "\n=== DATABASE CONNECTION ===\n";
try {
    $envContent = file_get_contents($envFile);
    preg_match('/DB_HOST=(.+)/', $envContent, $host);
    preg_match('/DB_PORT=(.+)/', $envContent, $port);
    preg_match('/DB_DATABASE=(.+)/', $envContent, $database);
    preg_match('/DB_USERNAME=(.+)/', $envContent, $username);
    
    if ($host && $database && $username) {
        echo "DB Host: " . trim($host[1]) . "\n";
        echo "DB Port: " . trim($port[1] ?? '3306') . "\n";
        echo "DB Database: " . trim($database[1]) . "\n";
        echo "DB Username: " . trim($username[1]) . "\n";
    }
} catch (Exception $e) {
    echo "Could not read database config\n";
}

// 8. Check required PHP extensions
echo "\n=== PHP EXTENSIONS ===\n";
$required = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'json', 'curl'];
foreach ($required as $ext) {
    $loaded = extension_loaded($ext) ? '✓' : '✗';
    echo "$loaded $ext\n";
}

// 9. Check Google Auth Controller
echo "\n=== GOOGLE AUTH FILES ===\n";
$googleController = $basePath . '/app/Http/Controllers/Auth/GoogleAuthController.php';
if (file_exists($googleController)) {
    echo "✓ GoogleAuthController.php exists (size: " . filesize($googleController) . " bytes)\n";
} else {
    echo "✗ GoogleAuthController.php NOT found\n";
}

$googleView = $basePath . '/resources/views/auth/google-complete-profile.blade.php';
if (file_exists($googleView)) {
    echo "✓ google-complete-profile.blade.php exists\n";
} else {
    echo "✗ google-complete-profile.blade.php NOT found\n";
}

// 10. Check routes
echo "\n=== ROUTES CHECK ===\n";
$authRoutes = $basePath . '/routes/auth.php';
if (file_exists($authRoutes)) {
    $content = file_get_contents($authRoutes);
    if (strpos($content, 'GoogleAuthController') !== false) {
        echo "✓ Google auth routes defined\n";
    } else {
        echo "✗ Google auth routes NOT found\n";
    }
} else {
    echo "✗ auth.php routes file NOT found\n";
}

// 11. Test Laravel bootstrap
echo "\n=== LARAVEL BOOTSTRAP TEST ===\n";
try {
    require $basePath . '/vendor/autoload.php';
    echo "✓ Composer autoload works\n";
    
    $app = require_once $basePath . '/bootstrap/app.php';
    echo "✓ Laravel app bootstrap works\n";
} catch (Exception $e) {
    echo "✗ Bootstrap error: " . $e->getMessage() . "\n";
}

echo "\n=== RECOMMENDATIONS ===\n";
echo "1. Check the Laravel log file for detailed errors\n";
echo "2. Ensure all cache files are cleared\n";
echo "3. Verify storage directories are writable (755 or 775)\n";
echo "4. Check database connection settings in .env\n";
echo "5. Run: php artisan config:clear\n";
echo "6. Run: php artisan cache:clear\n";
echo "7. Run: php artisan view:clear\n";

echo "\n⚠️ IMPORTANT: Delete this file (check-error.php) after use!\n";
echo "</pre>";
?>
