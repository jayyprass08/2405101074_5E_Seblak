<?php
define('API_MODE', true);
require_once __DIR__ . '/../config.php';
session_start();

header('Content-Type: application/json; charset=utf-8');

function out($data, int $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function fail(string $msg, int $code = 400) {
    out(['ok' => false, 'error' => $msg], $code);
}
function body(): array {
    $raw = file_get_contents('php://input');
    $j = json_decode($raw, true);
    return is_array($j) ? $j : $_POST;
}
function require_admin() {
    if (empty($_SESSION['admin_id'])) fail('Belum login admin.', 401);
}

// Ubah baris menu DB -> bentuk objek yang dipakai front-end (sama dgn data.js lama)
function menu_row_to_js(array $r, array $bahan): array {
    return [
        'id'           => $r['kode'],
        'dbId'         => (int)$r['id'],
        'name'         => $r['nama'],
        'category'     => $r['kategori_id'],
        'price'        => (int)$r['harga'],
        'spicyLevel'   => 0,
        'desc'         => $r['deskripsi'],
        'image'        => $r['gambar'] ?: 'images/logo.jpg',
        'isBestSeller' => (bool)$r['best_seller'],
        'ingredients'  => $bahan,
        'portion'      => $r['porsi'],
        'prepTime'     => $r['waktu_saji'],
        'allowSpicy'   => (bool)$r['boleh_pedas'],
        'stock'        => (int)$r['stok'],
    ];
}

function fetch_menu(PDO $db, bool $onlyActive = true): array {
    $sql = "SELECT * FROM menu" . ($onlyActive ? " WHERE aktif" : "") . " ORDER BY id";
    $rows = $db->query($sql)->fetchAll();
    $bahan = [];
    foreach ($db->query("SELECT menu_id, nama_bahan FROM bahan_menu ORDER BY id") as $b) {
        $bahan[$b['menu_id']][] = $b['nama_bahan'];
    }
    return array_map(fn($r) => menu_row_to_js($r, $bahan[$r['id']] ?? []), $rows);
}

function sync_bahan(PDO $db, int $menuId, array $list) {
    $db->prepare("DELETE FROM bahan_menu WHERE menu_id = ?")->execute([$menuId]);
    $ins = $db->prepare("INSERT INTO bahan_menu (menu_id, nama_bahan) VALUES (?, ?)");
    foreach ($list as $n) {
        $n = trim((string)$n);
        if ($n !== '') $ins->execute([$menuId, mb_substr($n, 0, 80)]);
    }
}
