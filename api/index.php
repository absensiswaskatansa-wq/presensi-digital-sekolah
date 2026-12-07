<?php
/**
 * Vercel Serverless Front-Controller (Single Function Entrypoint)
 * Mengarahkan semua request halaman & endpoint API ke file PHP modular di root / endpoints.
 */

declare(strict_types=1);

$rootDir = realpath(__DIR__ . '/..');
$uriPath = (string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$relPath = ltrim($uriPath, '/');

if ($relPath === '' || $relPath === '/') {
    $relPath = 'index.php';
}

// Blokir akses langsung ke folder sensitif
$blockedPrefixes = ['config/', 'includes/', 'endpoints/', '.git', '.env'];
foreach ($blockedPrefixes as $prefix) {
    if (str_starts_with($relPath, $prefix)) {
        http_response_code(403);
        echo '403 Forbidden';
        exit;
    }
}

// Map request /api/*.php ke folder endpoints/*.php
$scriptName = '/' . $relPath;
if (str_starts_with($relPath, 'api/')) {
    $apiFile = substr($relPath, 4);
    if ($apiFile === '' || $apiFile === 'index.php') {
        http_response_code(404);
        echo '404 Not Found';
        exit;
    }
    $targetRel = 'endpoints/' . $apiFile;
} else {
    $targetRel = $relPath;
}

$targetAbs = realpath($rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $targetRel));

if (
    $targetAbs === false
    || !str_starts_with($targetAbs, $rootDir . DIRECTORY_SEPARATOR)
    || !is_file($targetAbs)
    || strtolower(pathinfo($targetAbs, PATHINFO_EXTENSION)) !== 'php'
) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

$_SERVER['SCRIPT_NAME'] = $scriptName;
$_SERVER['PHP_SELF']    = $scriptName;

chdir(dirname($targetAbs));
require $targetAbs;

