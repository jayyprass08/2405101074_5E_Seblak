<?php
// GET -> menu aktif + opsi prasmanan (kuah & topping)
require __DIR__ . '/bootstrap.php';

try {
    $kuah = $koneksi->query("SELECT id, nama AS name, harga AS price FROM kuah_prasmanan WHERE aktif ORDER BY id")->fetchAll();
    $top  = $koneksi->query("SELECT id, nama AS name, harga AS price FROM topping_prasmanan WHERE aktif ORDER BY length(id), id")->fetchAll();
    foreach ($kuah as &$k) $k['price'] = (int)$k['price'];
    foreach ($top as &$t)  $t['price'] = (int)$t['price'];

    out([
        'ok'     => true,
        'menu'   => fetch_menu($koneksi, true),
        'custom' => ['soups' => $kuah, 'toppings' => $top],
    ]);
} catch (Throwable $e) {
    fail('Gagal memuat menu: ' . $e->getMessage(), 500);
}
