<?php
// =====================================================================
// Koneksi PostgreSQL (database dari seblak.sql)
// Sesuaikan $password dengan password user postgres di pgAdmin Anda.
// =====================================================================
$host     = "localhost";
$port     = "5432";
$dbname   = "2405101074_5E_UTS";
$username = "postgres";
$password = "root";

try {
    $koneksi = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    if (defined('API_MODE')) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'Koneksi database gagal: ' . $e->getMessage()]);
        exit;
    }
    die("Koneksi database gagal: " . $e->getMessage());
}
