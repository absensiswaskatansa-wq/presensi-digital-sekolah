<?php
/**
 * Konfigurasi Koneksi Database (PDO MySQL)
 * Mendukung Localhost (XAMPP) maupun Environment Variables di Vercel + Cloud MySQL (TiDB/Aiven/Railway)
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

if (!function_exists('envVal')) {
    function envVal(string $key, string $default = ''): string
    {
        $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($val === false || $val === null || $val === '') {
            return $default;
        }
        return (string)$val;
    }
}

if (!function_exists('isServerlessEnv')) {
    function isServerlessEnv(): bool
    {
        return envVal('VERCEL') !== '' || envVal('VERCEL_ENV') !== '' || envVal('USE_DB_MEDIA') === '1';
    }
}

define('DB_HOST', envVal('DB_HOST', '127.0.0.1'));
define('DB_PORT', envVal('DB_PORT', '3306'));
define('DB_NAME', envVal('DB_NAME', 'presensi_digital_sekolah'));
define('DB_USER', envVal('DB_USER', 'root'));
define('DB_PASS', envVal('DB_PASS', ''));
define('DB_CHARSET', 'utf8mb4');

/**
 * Mengembalikan instance PDO singleton.
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    // Dukungan SSL/TLS untuk Cloud MySQL (TiDB Cloud, Aiven, PlanetScale, Railway)
    $useSsl = strtolower(envVal('DB_SSL', '')) === '1' || strtolower(envVal('DB_SSL', '')) === 'true';
    $sslCa  = envVal('DB_SSL_CA', '');
    if ($useSsl || $sslCa !== '') {
        if ($sslCa !== '' && file_exists($sslCa)) {
            $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
        } else {
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            if (defined('PDO::MYSQL_ATTR_SSL_CA')) {
                $sysCa = '/etc/ssl/certs/ca-certificates.crt';
                if (file_exists($sysCa)) {
                    $options[PDO::MYSQL_ATTR_SSL_CA] = $sysCa;
                }
            }
        }
    }

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        $pdo->exec("SET time_zone = '+07:00'");
    } catch (PDOException $e) {
        http_response_code(500);
        die(
            '<div style="font-family:sans-serif;max-width:640px;margin:40px auto;padding:24px;border-radius:16px;background:#fff;border:1px solid #fecaca;color:#991b1b;">'
            . '<h2 style="margin-top:0;">Koneksi Database Gagal</h2>'
            . '<p>Pastikan server MySQL aktif, variabel environment (<code>DB_HOST</code>, <code>DB_PORT</code>, <code>DB_NAME</code>, <code>DB_USER</code>, <code>DB_PASS</code>) sudah benar, dan file <code>database.sql</code> sudah diimpor ke database <strong>' . htmlspecialchars(DB_NAME) . '</strong>.</p>'
            . '<p style="font-size:13px;color:#6b7280;">Detail: ' . htmlspecialchars($e->getMessage()) . '</p>'
            . '</div>'
        );
    }

    return $pdo;
}
