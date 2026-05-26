<?php
/**
 * NusaShuttle - Konfigurasi Database
 * Sesuaikan DB_HOST, DB_USER, DB_PASS, DB_NAME dengan server Anda
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dbshuttle');
define('DB_PORT', 3306);

/**
 * Membuat koneksi PDO ke database
 * @return PDO
 */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT
             . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $msg = htmlspecialchars($e->getMessage());
            die("<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'>
                <title>Koneksi Database Gagal</title>
                <style>
                  body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f8f9fa;margin:0}
                  .box{background:#fff;border-radius:12px;padding:40px;max-width:520px;width:100%;box-shadow:0 4px 20px rgba(0,0,0,.1);text-align:center}
                  .icon{font-size:3rem;margin-bottom:16px}
                  h2{color:#e53e3e;margin-bottom:8px}
                  p{color:#666;line-height:1.6;margin-bottom:12px}
                  code{background:#f0f0f0;padding:4px 10px;border-radius:6px;font-size:.85rem;display:block;margin:10px 0;text-align:left;word-break:break-all}
                  .steps{text-align:left;background:#f8f9fa;border-radius:8px;padding:16px;margin-top:16px}
                  .steps li{margin-bottom:6px;font-size:.9rem;color:#444}
                </style></head><body>
                <div class='box'>
                  <div class='icon'>⚠️</div>
                  <h2>Koneksi Database Gagal</h2>
                  <p>Tidak dapat terhubung ke database <strong>" . DB_NAME . "</strong> di <strong>" . DB_HOST . "</strong>.</p>
                  <code>$msg</code>
                  <div class='steps'>
                    <strong>Langkah perbaikan:</strong>
                    <ol>
                      <li>Pastikan <strong>MySQL/MariaDB</strong> sudah berjalan di XAMPP/Laragon</li>
                      <li>Import file <code>database/nusashuttle.sql</code> ke phpMyAdmin</li>
                      <li>Sesuaikan <code>DB_USER</code> dan <code>DB_PASS</code> di <code>config/database.php</code></li>
                    </ol>
                  </div>
                </div></body></html>");
        }
    }
    return $pdo;
}

/**
 * Helper: jalankan query dengan parameter
 */
function dbQuery(string $sql, array $params = []): \PDOStatement {
    $stmt = getDB()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Helper: ambil satu baris
 */
function dbRow(string $sql, array $params = []): ?array {
    $row = dbQuery($sql, $params)->fetch();
    return $row ?: null;
}

/**
 * Helper: ambil semua baris
 */
function dbRows(string $sql, array $params = []): array {
    return dbQuery($sql, $params)->fetchAll();
}
