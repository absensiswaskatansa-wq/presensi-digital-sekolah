<?php
/**
 * Penampil Media Asset dari Database (untuk deployment Serverless/Vercel)
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

$key = trim((string)($_GET['key'] ?? ''));
if ($key === '') {
    http_response_code(404);
    exit;
}

$pdo = getDB();
ensureMediaAssetsTable($pdo);

$st = $pdo->prepare("SELECT mime_type, data FROM media_assets WHERE asset_key = ? LIMIT 1");
$st->execute([$key]);
$row = $st->fetch();

if (!$row) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $row['mime_type']);
header('Cache-Control: public, max-age=86400');
echo $row['data'];
exit;

