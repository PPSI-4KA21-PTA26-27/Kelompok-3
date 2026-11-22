<?php
/**
 * FILE: config/koneksi.php
 * Inisialisasi koneksi database, session, keamanan header, dan autoload file logika aplikasi.
 */

// ===== PENGATURAN DATABASE =====
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "kranji_auto";

// Mode Debug (true = tampilkan error mentah, false = sembunyikan saat produksi)
define('APP_DEBUG', true);            
// Nomor WhatsApp Admin Utama
define('WA_ADMIN', '6285773022115');  
// ================================================================

date_default_timezone_set("Asia/Jakarta");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
ini_set('display_errors', APP_DEBUG ? '1' : '0');

try {
    $conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    mysqli_set_charset($conn, "utf8mb4");
    mysqli_query($conn, "SET time_zone = '+07:00'");
} catch (Throwable $e) {
    // Penanganan error jika koneksi database terputus
    error_log($e->getMessage());
    http_response_code(500);
    die(APP_DEBUG ? "Koneksi gagal: " . $e->getMessage() : "Layanan sedang bermasalah. Coba lagi nanti.");
}

// Konfigurasi keamanan Session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

// Header Keamanan
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
}

// Memuat helper dan logika aplikasi (Service Layer)
$ROOT = dirname(__DIR__);
require $ROOT . "/config/helper.php";
require $ROOT . "/app/slot.php";
require $ROOT . "/app/pesanan.php";
require $ROOT . "/app/tampilan.php";
require $ROOT . "/app/admin.php"; 