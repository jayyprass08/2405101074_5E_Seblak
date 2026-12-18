<?php
// POST -> buat pesanan baru | GET ?id=SBK-123456 -> lacak pesanan
require __DIR__ . '/bootstrap.php';
$db = $koneksi;

function load_order(PDO $db, string $id): ?array {
    $st = $db->prepare("SELECT * FROM v_status_pesanan WHERE id = ?");
    $st->execute([$id]);
    $o = $st->fetch();
    if (!$o) return null;

    $it = $db->prepare("SELECT nama_item, harga_satuan, qty FROM detail_pesanan WHERE pesanan_id = ? ORDER BY id");
    $it->execute([$id]);
    $items = [];
    foreach ($it as $r) {
        $items[] = ['name' => $r['nama_item'], 'price' => (int)$r['harga_satuan'], 'qty' => (int)$r['qty']];
    }
    return [
        'id'         => $o['id'],
        'name'       => $o['nama_pelanggan'],
        'type'       => $o['tipe_pesanan'],
        'payment'    => $o['metode_bayar'],
        'address'    => $o['alamat'] ?? '',
        'landmark'   => $o['patokan'] ?? '',
        'time'       => date('d M Y, H:i', strtotime($o['waktu_pesan'])),
        'statusStep' => (int)$o['status_step'],
        'total'      => (int)$o['total'],
        'items'      => $items,
    ];
}

// ---------------- GET: lacak ----------------
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = strtoupper(trim($_GET['id'] ?? ''));
    if (!preg_match('/^SBK-[0-9]{6}$/', $id)) fail('Format ID pesanan tidak valid.', 400);
    $o = load_order($db, $id);
    if (!$o) fail('ID Pesanan tidak ditemukan!', 404);
    out(['ok' => true, 'order' => $o]);
}

// ---------------- POST: checkout ----------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Method tidak didukung.', 405);

$in      = body();
$name    = trim($in['name'] ?? '');
$phone   = trim($in['phone'] ?? '');
$type    = $in['type'] ?? '';
$payment = $in['payment'] ?? '';
$notes   = trim($in['notes'] ?? '');
$address = trim($in['address'] ?? '');
$landmark= trim($in['landmark'] ?? '');
$items   = $in['items'] ?? [];

if ($name === '' || $phone === '')                          fail('Harap isi Nama dan Nomor WhatsApp Anda!');
if (!in_array($type, ['Dine-in', 'Takeaway', 'Delivery'], true))  fail('Tipe pesanan tidak valid.');
if (!in_array($payment, ['QRIS', 'Cash', 'Transfer'], true))      fail('Metode pembayaran tidak valid.');
if ($type === 'Delivery' && $payment === 'Cash')            fail('Pesanan Delivery tidak bisa dibayar tunai. Pilih QRIS atau Transfer.');
if ($type === 'Delivery' && $address === '')                fail('Pesanan Delivery wajib mengisi alamat pengantaran!');
if (!is_array($items) || count($items) === 0)               fail('Keranjang kosong.');
if ($type !== 'Delivery') { $address = null; $landmark = null; }

try {
    $db->beginTransaction();

    // buat ID unik (retry bila bentrok)
    $orderId = null;
    for ($i = 0; $i < 10 && !$orderId; $i++) {
        $cand = 'SBK-' . random_int(100000, 999999);
        $cek = $db->prepare("SELECT 1 FROM pesanan WHERE id = ?");
        $cek->execute([$cand]);
        if (!$cek->fetch()) $orderId = $cand;
    }
    if (!$orderId) throw new RuntimeException('Gagal membuat ID pesanan.');

    $db->prepare("INSERT INTO pesanan (id, nama_pelanggan, no_whatsapp, tipe_pesanan, metode_bayar, catatan, alamat, patokan)
                  VALUES (?,?,?,?,?,?,?,?)")
       ->execute([$orderId, $name, $phone, $type, $payment, $notes ?: null, $address, $landmark ?: null]);

    $insDetail = $db->prepare("INSERT INTO detail_pesanan
        (pesanan_id, menu_id, kuah_id, nama_item, deskripsi, level_pedas, harga_satuan, qty)
        VALUES (?,?,?,?,?,?,?,?) RETURNING id");
    $insTop = $db->prepare("INSERT INTO detail_pesanan_topping (detail_id, topping_id, nama, harga) VALUES (?,?,?,?)");

    // total qty per menu (varian level pedas digabung) untuk cek stok
    $perMenu = [];
    foreach ($items as $it) {
        if (empty($it['custom'])) {
            $k = (string)($it['menuId'] ?? '');
            $perMenu[$k] = ($perMenu[$k] ?? 0) + max(1, (int)($it['qty'] ?? 1));
        }
    }
    $menuRows = [];
    foreach ($perMenu as $kode => $qtyTotal) {
        $st = $db->prepare("SELECT * FROM menu WHERE kode = ? AND aktif FOR UPDATE");
        $st->execute([$kode]);
        $m = $st->fetch();
        if (!$m) throw new RuntimeException("Menu '$kode' tidak ditemukan.");
        if ($qtyTotal > (int)$m['stok']) {
            throw new RuntimeException("Stok {$m['nama']} tinggal {$m['stok']}. Kurangi jumlah pesanan Anda.");
        }
        $menuRows[$kode] = $m;
    }

    foreach ($items as $it) {
        $qty   = max(1, (int)($it['qty'] ?? 1));
        $spicy = isset($it['spicy']) && $it['spicy'] !== null ? max(0, min(5, (int)$it['spicy'])) : null;

        if (!empty($it['custom'])) {
            // ----- Seblak Custom (harga dihitung ulang di server) -----
            $soupId = (string)($it['soupId'] ?? '');
            $st = $db->prepare("SELECT id, nama FROM kuah_prasmanan WHERE id = ? AND aktif");
            $st->execute([$soupId]);
            $kuah = $st->fetch();
            if (!$kuah) throw new RuntimeException('Jenis kuah tidak valid.');

            $tops = [];
            foreach (($it['toppingIds'] ?? []) as $tid) {
                $st = $db->prepare("SELECT id, nama, harga FROM topping_prasmanan WHERE id = ? AND aktif");
                $st->execute([(string)$tid]);
                if ($t = $st->fetch()) $tops[] = $t;
            }
            if (!$tops) throw new RuntimeException('Seblak custom minimal 1 topping.');

            // sama dengan calculateCustomPrice() di script.js: total harga topping
            $harga = array_sum(array_map(fn($t) => (int)$t['harga'], $tops));
            $nama  = 'Seblak Custom (Kuah ' . trim($kuah['nama']) . ', Pedas Lvl ' . ($spicy ?? 1) . ')';
            $desk  = 'Topping: ' . implode(', ', array_map(fn($t) => $t['nama'], $tops));

            $insDetail->execute([$orderId, null, $kuah['id'], $nama, $desk, $spicy ?? 1, $harga, $qty]);
            $detailId = $insDetail->fetchColumn();
            foreach ($tops as $t) $insTop->execute([$detailId, $t['id'], $t['nama'], (int)$t['harga']]);
        } else {
            // ----- Menu biasa -----
            $m = $menuRows[(string)($it['menuId'] ?? '')] ?? null;
            if (!$m) throw new RuntimeException('Menu tidak valid.');
            if (!$m['boleh_pedas']) $spicy = null;
            elseif ($spicy === null) $spicy = 1;

            $nama = $spicy === null ? $m['nama'] : "{$m['nama']} (Pedas Lvl $spicy)";
            // trigger trg_kurangi_stok mengurangi stok & trg_total_detail menghitung total
            $insDetail->execute([$orderId, $m['id'], null, $nama, $m['deskripsi'], $spicy, (int)$m['harga'], $qty]);
        }
    }

    $db->commit();
    out(['ok' => true, 'order' => load_order($db, $orderId)]);
} catch (RuntimeException $e) {
    if ($db->inTransaction()) $db->rollBack();
    fail($e->getMessage(), 422);
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    fail('Gagal menyimpan pesanan: ' . $e->getMessage(), 500);
}
