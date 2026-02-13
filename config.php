<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'batik_cukurukuk');

// Koneksi Database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Konfigurasi Website
define('SITE_NAME', 'BATIK CUKURUKUK');
define('SITE_URL', 'http://shop.apacoba.xyz');
define('UPLOAD_DIR', 'uploads/');

// Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>