<?php
// Semua aksi admin, dipanggil dengan ?action=...
require __DIR__ . '/bootstrap.php';
$db = $koneksi;
$action = $_GET['action'] ?? '';

try {
    switch ($action) {

    case 'login': {
        $in = body();
        $st = $db->prepare("SELECT id, nama, (password_hash = crypt(:p, password_hash)) AS ok FROM admin WHERE username = :u");
        $st->execute([':p' => (string)($in['password'] ?? ''), ':u' => trim($in['username'] ?? '')]);
        $a = $st->fetch();
        if (!$a || !$a['ok']) fail('Username atau password salah.', 401);
        session_regenerate_id(true);
        $_SESSION['admin_id']   = (int)$a['id'];
        $_SESSION['admin_nama'] = $a['nama'];
        out(['ok' => true, 'nama' => $a['nama']]);
    }

    case 'logout':
        $_SESSION = [];
        session_destroy();
        out(['ok' => true]);

    case 'me':
        out(['ok' => true, 'loggedIn' => !empty($_SESSION['admin_id']), 'nama' => $_SESSION['admin_nama'] ?? null]);

    case 'orders': {
        require_admin();
        $rows = $db->query("SELECT p.*, 
                (SELECT COALESCE(SUM(qty),0) FROM detail_pesanan d WHERE d.pesanan_id = p.id) AS jml_item
                FROM pesanan p ORDER BY p.waktu_pesan DESC")->fetchAll();
        $det = [];
        foreach ($db->query("SELECT pesanan_id, nama_item, harga_satuan, qty FROM detail_pesanan ORDER BY id") as $d) {
            $det[$d['pesanan_id']][] = ['name' => $d['nama_item'], 'price' => (int)$d['harga_satuan'], 'qty' => (int)$d['qty']];
        }
        $orders = array_map(fn($r) => [
            'id' => $r['id'], 'name' => $r['nama_pelanggan'], 'phone' => $r['no_whatsapp'],
            'type' => $r['tipe_pesanan'], 'payment' => $r['metode_bayar'], 'notes' => $r['catatan'] ?? '',
            'address' => $r['alamat'] ?? '', 'landmark' => $r['patokan'] ?? '',
            'time' => date('d M Y, H:i', strtotime($r['waktu_pesan'])),
            'statusStep' => (int)$r['status_step'], 'total' => (int)$r['total'],
            'items' => $det[$r['id']] ?? [],
        ], $rows);
        out(['ok' => true, 'orders' => $orders]);
    }

    case 'set_status': {
        require_admin();
        $in = body();
        $step = (int)($in['step'] ?? 0);
        if ($step < 1 || $step > 3) fail('Status tidak valid.');
        $st = $db->prepare("UPDATE pesanan SET status_step = ? WHERE id = ?");
        $st->execute([$step, (string)($in['id'] ?? '')]);
        out(['ok' => true]);
    }

    case 'delete_order': {
        require_admin();
        $in = body();
        $db->prepare("DELETE FROM pesanan WHERE id = ?")->execute([(string)($in['id'] ?? '')]);
        out(['ok' => true]);
    }

    case 'menu_list':
        require_admin();
        out(['ok' => true, 'menu' => fetch_menu($db, false)]);

    case 'menu_save': {
        require_admin();
        $in = body();
        $kode   = trim($in['id'] ?? '');
        $nama   = trim($in['name'] ?? '');
        $kat    = $in['category'] ?? '';
        $harga  = (int)($in['price'] ?? -1);
        $stok   = (int)($in['stock'] ?? -1);
        if ($nama === '' || $harga < 0 || $stok < 0) fail('Nama, harga, dan stok wajib diisi dengan benar.');
        $cek = $db->prepare("SELECT 1 FROM kategori WHERE id = ?");
        $cek->execute([$kat]);
        if (!$cek->fetch()) fail('Kategori tidak valid.');

        $vals = [
            $kat, $nama, trim($in['desc'] ?? ''), $harga, trim($in['image'] ?? '') ?: 'images/logo.jpg',
            !empty($in['isBestSeller']) ? 't' : 'f', !empty($in['allowSpicy']) ? 't' : 'f',
            trim($in['portion'] ?? ''), trim($in['prepTime'] ?? ''), $stok,
        ];
        $db->beginTransaction();
        if ($kode !== '') {
            $st = $db->prepare("UPDATE menu SET kategori_id=?, nama=?, deskripsi=?, harga=?, gambar=?, best_seller=?, boleh_pedas=?, porsi=?, waktu_saji=?, stok=? WHERE kode=? RETURNING id");
            $st->execute([...$vals, $kode]);
        } else {
            $next = (int)$db->query("SELECT COALESCE(MAX(id),0)+1 FROM menu")->fetchColumn();
            $kode = 'menu-' . $next;
            while ($db->query("SELECT 1 FROM menu WHERE kode = " . $db->quote($kode))->fetch()) { $next++; $kode = 'menu-' . $next; }
            $st = $db->prepare("INSERT INTO menu (kategori_id, nama, deskripsi, harga, gambar, best_seller, boleh_pedas, porsi, waktu_saji, stok, kode) VALUES (?,?,?,?,?,?,?,?,?,?,?) RETURNING id");
            $st->execute([...$vals, $kode]);
        }
        $menuId = (int)$st->fetchColumn();
        if (!$menuId) { $db->rollBack(); fail('Menu tidak ditemukan.', 404); }
        sync_bahan($db, $menuId, is_array($in['ingredients'] ?? null) ? $in['ingredients'] : []);
        $db->commit();
        out(['ok' => true, 'id' => $kode]);
    }

    case 'menu_delete': {
        require_admin();
        $in = body();
        // Riwayat pesanan tetap aman: detail_pesanan.menu_id jadi NULL (snapshot nama/harga tersimpan)
        $db->prepare("DELETE FROM menu WHERE kode = ?")->execute([(string)($in['id'] ?? '')]);
        out(['ok' => true]);
    }

    case 'set_stock': {
        require_admin();
        $in = body();
        $stok = (int)($in['stock'] ?? -1);
        if ($stok < 0) fail('Stok tidak valid.');
        $db->prepare("UPDATE menu SET stok = ? WHERE kode = ?")->execute([$stok, (string)($in['id'] ?? '')]);
        out(['ok' => true]);
    }

    case 'reset_stock': {
        require_admin();
        $db->exec("UPDATE menu SET stok = CASE kode
            WHEN 'menu-1' THEN 20 WHEN 'menu-2' THEN 20 WHEN 'menu-3' THEN 20
            WHEN 'menu-4' THEN 15 WHEN 'menu-5' THEN 15 WHEN 'menu-6' THEN 15
            WHEN 'menu-7' THEN 30 WHEN 'menu-8' THEN 30 ELSE 10 END");
        out(['ok' => true]);
    }

    case 'upload_image': {
        require_admin();
        if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) fail('Upload gagal.');
        $f = $_FILES['file'];
        if ($f['size'] > 3 * 1024 * 1024) fail('Ukuran gambar maksimal 3 MB.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
        if (!$ext) fail('Format gambar harus JPG, PNG, WEBP, atau GIF.');
        $dir = __DIR__ . '/../images/uploads';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $nm = 'menu_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], "$dir/$nm")) fail('Gagal menyimpan file.', 500);
        out(['ok' => true, 'path' => 'images/uploads/' . $nm]);
    }

    default:
        fail('Aksi tidak dikenal.', 404);
    }
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    fail('Kesalahan server: ' . $e->getMessage(), 500);
}
