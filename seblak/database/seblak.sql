-- =====================================================================
-- LANGKAH 2: Skema + data awal
-- Di pgAdmin: klik kanan database "seblak_db" > Query Tool,
-- buka file ini, lalu Execute (F5).
-- Aman dijalankan ulang (DROP ... IF EXISTS di awal).
-- =====================================================================

BEGIN;

-- Untuk hash password admin (bcrypt)
CREATE EXTENSION IF NOT EXISTS pgcrypto;

-- ---------------------------------------------------------------------
-- Bersihkan objek lama (urutan: anak dulu, baru induk)
-- ---------------------------------------------------------------------
DROP VIEW  IF EXISTS v_status_pesanan;
DROP TABLE IF EXISTS detail_pesanan_topping CASCADE;
DROP TABLE IF EXISTS detail_pesanan         CASCADE;
DROP TABLE IF EXISTS pesanan                CASCADE;
DROP TABLE IF EXISTS status_pesanan         CASCADE;
DROP TABLE IF EXISTS bahan_menu             CASCADE;
DROP TABLE IF EXISTS menu                   CASCADE;
DROP TABLE IF EXISTS kategori               CASCADE;
DROP TABLE IF EXISTS kuah_prasmanan         CASCADE;
DROP TABLE IF EXISTS topping_prasmanan      CASCADE;
DROP TABLE IF EXISTS admin                  CASCADE;
DROP FUNCTION IF EXISTS fn_kurangi_stok()      CASCADE;
DROP FUNCTION IF EXISTS fn_hitung_total()      CASCADE;
DROP FUNCTION IF EXISTS fn_buat_id_pesanan()   CASCADE;

-- ---------------------------------------------------------------------
-- 1. KATEGORI  (seblak / baci / minuman)
-- ---------------------------------------------------------------------
CREATE TABLE kategori (
    id     VARCHAR(20)  PRIMARY KEY,           -- 'seblak', 'baci', 'minuman'
    label  VARCHAR(50)  NOT NULL,
    ikon   VARCHAR(50)                          -- nama ikon Font Awesome
);

-- ---------------------------------------------------------------------
-- 2. MENU
-- ---------------------------------------------------------------------
CREATE TABLE menu (
    id            SERIAL       PRIMARY KEY,
    kode          VARCHAR(20)  NOT NULL UNIQUE,  -- 'menu-1', dst (sama dengan data.js)
    kategori_id   VARCHAR(20)  NOT NULL REFERENCES kategori(id) ON UPDATE CASCADE,
    nama          VARCHAR(100) NOT NULL,
    deskripsi     TEXT,
    harga         INTEGER      NOT NULL CHECK (harga >= 0),
    gambar        VARCHAR(500),                  -- path lokal atau URL
    best_seller   BOOLEAN      NOT NULL DEFAULT FALSE,
    boleh_pedas   BOOLEAN      NOT NULL DEFAULT TRUE,
    porsi         VARCHAR(60),
    waktu_saji    VARCHAR(30),
    stok          INTEGER      NOT NULL DEFAULT 10 CHECK (stok >= 0),
    aktif         BOOLEAN      NOT NULL DEFAULT TRUE,
    dibuat_pada   TIMESTAMPTZ  NOT NULL DEFAULT now()
);
CREATE INDEX idx_menu_kategori ON menu(kategori_id);

-- ---------------------------------------------------------------------
-- 3. BAHAN MENU  (daftar bahan per menu)
-- ---------------------------------------------------------------------
CREATE TABLE bahan_menu (
    id          SERIAL       PRIMARY KEY,
    menu_id     INTEGER      NOT NULL REFERENCES menu(id) ON DELETE CASCADE,
    nama_bahan  VARCHAR(80)  NOT NULL
);
CREATE INDEX idx_bahan_menu ON bahan_menu(menu_id);

-- ---------------------------------------------------------------------
-- 4. PRASMANAN: kuah & topping (customOptions di script.js)
-- ---------------------------------------------------------------------
CREATE TABLE kuah_prasmanan (
    id     VARCHAR(20)  PRIMARY KEY,
    nama   VARCHAR(80)  NOT NULL,
    harga  INTEGER      NOT NULL CHECK (harga >= 0),
    aktif  BOOLEAN      NOT NULL DEFAULT TRUE
);

CREATE TABLE topping_prasmanan (
    id     VARCHAR(20)  PRIMARY KEY,
    nama   VARCHAR(80)  NOT NULL,
    harga  INTEGER      NOT NULL CHECK (harga >= 0),
    aktif  BOOLEAN      NOT NULL DEFAULT TRUE
);

-- ---------------------------------------------------------------------
-- 5. STATUS PESANAN (ORDER_STATUS di data.js)
-- ---------------------------------------------------------------------
CREATE TABLE status_pesanan (
    step   SMALLINT     PRIMARY KEY CHECK (step BETWEEN 1 AND 3),
    label  VARCHAR(30)  NOT NULL,
    ikon   VARCHAR(50)
);

-- ---------------------------------------------------------------------
-- 6. PESANAN
--    ID mengikuti format situs: SBK-123456
-- ---------------------------------------------------------------------
CREATE FUNCTION fn_buat_id_pesanan() RETURNS VARCHAR AS $$
    SELECT 'SBK-' || (100000 + floor(random() * 900000))::int;
$$ LANGUAGE sql VOLATILE;

CREATE TABLE pesanan (
    id              VARCHAR(12)  PRIMARY KEY DEFAULT fn_buat_id_pesanan()
                                 CHECK (id ~ '^SBK-[0-9]{6}$'),
    nama_pelanggan  VARCHAR(100) NOT NULL,
    no_whatsapp     VARCHAR(20)  NOT NULL,
    tipe_pesanan    VARCHAR(10)  NOT NULL
                                 CHECK (tipe_pesanan IN ('Dine-in','Takeaway','Delivery')),
    metode_bayar    VARCHAR(10)  NOT NULL
                                 CHECK (metode_bayar IN ('QRIS','Cash','Transfer')),
    catatan         TEXT,
    alamat          TEXT,
    patokan         VARCHAR(200),
    status_step     SMALLINT     NOT NULL DEFAULT 1 REFERENCES status_pesanan(step),
    total           INTEGER      NOT NULL DEFAULT 0 CHECK (total >= 0),
    waktu_pesan     TIMESTAMPTZ  NOT NULL DEFAULT now(),
    -- Delivery wajib punya alamat (sama dengan validasi di script.js)
    CONSTRAINT chk_alamat_delivery
        CHECK (tipe_pesanan <> 'Delivery' OR (alamat IS NOT NULL AND length(trim(alamat)) > 0))
);
CREATE INDEX idx_pesanan_waktu  ON pesanan(waktu_pesan DESC);
CREATE INDEX idx_pesanan_status ON pesanan(status_step);

-- ---------------------------------------------------------------------
-- 7. DETAIL PESANAN
--    menu_id NULL  => Seblak Custom (prasmanan)
--    nama/harga disimpan sebagai snapshot agar nota lama tidak berubah
--    saat harga menu diubah.
-- ---------------------------------------------------------------------
CREATE TABLE detail_pesanan (
    id            SERIAL       PRIMARY KEY,
    pesanan_id    VARCHAR(12)  NOT NULL REFERENCES pesanan(id) ON DELETE CASCADE,
    menu_id       INTEGER      REFERENCES menu(id) ON DELETE SET NULL,
    kuah_id       VARCHAR(20)  REFERENCES kuah_prasmanan(id) ON DELETE SET NULL,
    nama_item     VARCHAR(200) NOT NULL,
    deskripsi     TEXT,
    level_pedas   SMALLINT     CHECK (level_pedas BETWEEN 0 AND 5),
    harga_satuan  INTEGER      NOT NULL CHECK (harga_satuan >= 0),
    qty           INTEGER      NOT NULL DEFAULT 1 CHECK (qty > 0),
    subtotal      INTEGER      GENERATED ALWAYS AS (harga_satuan * qty) STORED
);
CREATE INDEX idx_detail_pesanan ON detail_pesanan(pesanan_id);

-- Topping yang dipilih pada seblak custom
CREATE TABLE detail_pesanan_topping (
    id          SERIAL       PRIMARY KEY,
    detail_id   INTEGER      NOT NULL REFERENCES detail_pesanan(id) ON DELETE CASCADE,
    topping_id  VARCHAR(20)  REFERENCES topping_prasmanan(id) ON DELETE SET NULL,
    nama        VARCHAR(80)  NOT NULL,
    harga       INTEGER      NOT NULL CHECK (harga >= 0)
);
CREATE INDEX idx_detail_topping ON detail_pesanan_topping(detail_id);

-- ---------------------------------------------------------------------
-- 8. ADMIN
-- ---------------------------------------------------------------------
CREATE TABLE admin (
    id             SERIAL       PRIMARY KEY,
    username       VARCHAR(50)  NOT NULL UNIQUE,
    password_hash  TEXT         NOT NULL,
    nama           VARCHAR(100),
    dibuat_pada    TIMESTAMPTZ  NOT NULL DEFAULT now()
);

-- ---------------------------------------------------------------------
-- TRIGGER: stok berkurang otomatis saat item pesanan masuk
-- ---------------------------------------------------------------------
CREATE FUNCTION fn_kurangi_stok() RETURNS TRIGGER AS $$
BEGIN
    IF NEW.menu_id IS NOT NULL THEN
        UPDATE menu
           SET stok = GREATEST(0, stok - NEW.qty)
         WHERE id = NEW.menu_id;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_kurangi_stok
AFTER INSERT ON detail_pesanan
FOR EACH ROW EXECUTE FUNCTION fn_kurangi_stok();

-- ---------------------------------------------------------------------
-- TRIGGER: total pesanan dihitung ulang otomatis
--          (subtotal item + harga topping custom)
-- ---------------------------------------------------------------------
CREATE FUNCTION fn_hitung_total() RETURNS TRIGGER AS $$
DECLARE
    v_pesanan VARCHAR(12);
BEGIN
    IF TG_TABLE_NAME = 'detail_pesanan' THEN
        v_pesanan := COALESCE(NEW.pesanan_id, OLD.pesanan_id);
    ELSE
        SELECT pesanan_id INTO v_pesanan
          FROM detail_pesanan
         WHERE id = COALESCE(NEW.detail_id, OLD.detail_id);
    END IF;

    IF v_pesanan IS NOT NULL THEN
        UPDATE pesanan p
           SET total = COALESCE((
                   SELECT SUM(d.subtotal)
                     FROM detail_pesanan d
                    WHERE d.pesanan_id = p.id
               ), 0)
         WHERE p.id = v_pesanan;
    END IF;
    RETURN NULL;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_total_detail
AFTER INSERT OR UPDATE OR DELETE ON detail_pesanan
FOR EACH ROW EXECUTE FUNCTION fn_hitung_total();

-- Catatan: harga_satuan pada seblak custom sebaiknya sudah mencakup
-- harga kuah + topping (sama seperti calculateCustomPrice() di script.js),
-- jadi tabel detail_pesanan_topping hanya untuk rincian, bukan penambah total.

-- ---------------------------------------------------------------------
-- VIEW: untuk halaman "Lacak Status Pesanan"
-- ---------------------------------------------------------------------
CREATE VIEW v_status_pesanan AS
SELECT p.id,
       p.nama_pelanggan,
       p.tipe_pesanan,
       p.metode_bayar,
       p.alamat,
       p.patokan,
       p.total,
       p.waktu_pesan,
       p.status_step,
       s.label AS status_label
  FROM pesanan p
  JOIN status_pesanan s ON s.step = p.status_step;

-- =====================================================================
-- DATA AWAL (diambil dari js/data.js dan js/script.js)
-- =====================================================================

INSERT INTO kategori (id, label, ikon) VALUES
    ('seblak',  'Seblak',              'fa-fire'),
    ('baci',    'Bakso Aci',           'fa-circle-dot'),
    ('minuman', 'Minuman / Sampingan', 'fa-glass-water');

INSERT INTO status_pesanan (step, label, ikon) VALUES
    (1, 'Diterima',       'fa-file-invoice'),
    (2, 'Diproses',       'fa-fire-burner'),
    (3, 'Siap / Diantar', 'fa-circle-check');

INSERT INTO menu
    (kode, kategori_id, nama, deskripsi, harga, gambar, best_seller, boleh_pedas, porsi, waktu_saji, stok)
VALUES
 ('menu-1','seblak','Seblak Cuanki',
  'Seblak kuah pedas gurih dengan kencur asli, telur,kerupuk dan kwetaiw .',
  12000,'images/seblak-cuanki.jpeg',TRUE,TRUE,'1 mangkuk (± 350 gr)','10–15 menit',20),
 ('menu-2','seblak','Seblak Makaroni',
  'Seblak kuah pedas gurih dengan kencur asli, telur,kerupuk dan kwetaiw.',
  12000,'images/seblak-makaroni.jpeg',FALSE,TRUE,'1 mangkuk (± 350 gr)','10–15 menit',20),
 ('menu-3','seblak','Seblak Mie',
  'Seblak kuah pedas gurih dengan kencur asli, telur,kerupuk dan kwetaiw..',
  12000,'images/seblak-mie.jpeg',TRUE,TRUE,'1 mangkuk (± 350 gr)','10–15 menit',20),
 ('menu-4','baci','Bakso Aci Original',
  'Bakso aci kenyal dengan kuah kaldu yang di perpadukan sambel dan jeruk limau.',
  13000,'images/bakso-ori.jpeg',FALSE,TRUE,'1 mangkuk (± 300 gr)','8–10 menit',15),
 ('menu-5','baci','Bakso Aci Cuanki',
  'Bakso aci cuanki dengan kuah kaldu yang di perpadukan sambel dan jeruk limau.',
  16000,'images/bakso-cuanki.jpeg',TRUE,TRUE,'1 mangkuk (± 350 gr)','8–10 menit',15),
 ('menu-6','baci','Bakso Aci Tulangrangu',
  'Bakso aci dengan tulang rangu yang empuk, kuah kaldu gurih berpadu sambel dan jeruk limau.',
  16000,'images/bakso-tulangrangu.jpeg',FALSE,TRUE,'1 mangkuk (± 350 gr)','8–10 menit',15),
 ('menu-7','minuman','Es Teh Manis Jumbo',
  'Es teh manis segar pelepas dahaga dari daun teh pilihan.',
  5000,'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=600&q=80',
  FALSE,FALSE,'1 gelas jumbo (± 500 ml)','2–3 menit',30),
 ('menu-8','minuman','Es Jeruk Peras Jumbo',
  'Perasan jeruk peras alami manis dan asam netralkan rasa pedas.',
  7000,'https://images.unsplash.com/photo-1613478223719-2ab802602423?auto=format&fit=crop&w=600&q=80',
  FALSE,FALSE,'1 gelas jumbo (± 500 ml)','2–3 menit',30);

INSERT INTO bahan_menu (menu_id, nama_bahan)
SELECT m.id, b.nama
  FROM (VALUES
    ('menu-1','Aci cuanki'),('menu-1','Kerupuk'),('menu-1','Kwetiau'),('menu-1','Telur'),('menu-1','Kencur asli'),
    ('menu-2','Makaroni'),('menu-2','Kerupuk'),('menu-2','Kwetiau'),('menu-2','Telur'),('menu-2','Kencur asli'),
    ('menu-3','Mie'),('menu-3','Kerupuk'),('menu-3','Kwetiau'),('menu-3','Telur'),('menu-3','Kencur asli'),
    ('menu-4','Bakso aci'),('menu-4','Kuah kaldu sapi'),('menu-4','Sambal'),('menu-4','Jeruk limau'),
    ('menu-5','Bakso aci'),('menu-5','Cuanki'),('menu-5','Kuah kaldu sapi'),('menu-5','Sambal'),('menu-5','Jeruk limau'),
    ('menu-6','Bakso aci'),('menu-6','Tulang rangu'),('menu-6','Kuah kaldu sapi'),('menu-6','Sambal'),('menu-6','Jeruk limau'),
    ('menu-7','Teh pilihan'),('menu-7','Gula'),('menu-7','Es batu'),
    ('menu-8','Jeruk peras'),('menu-8','Gula'),('menu-8','Es batu')
  ) AS b(kode, nama)
  JOIN menu m ON m.kode = b.kode;

INSERT INTO kuah_prasmanan (id, nama, harga) VALUES
    ('Kencur',   'Original Kencur', 3000),
    ('Pedas',    'Kuah pedas',      3000),
    ('Original', 'Original',        3000);

INSERT INTO topping_prasmanan (id, nama, harga) VALUES
    ('t1',  'Sosis Merah',     2000),
    ('t2',  'Fish Roll',       2000),
    ('t3',  'Dumpling Ayam',   2500),
    ('t4',  'Dumpling Cheese', 2500),
    ('t5',  'Chikuwa',         2500),
    ('t6',  'Sosis Sapi',      3000),
    ('t7',  'Telur Ayam',      4000),
    ('t8',  'Bakso Sapi',      3000),
    ('t9',  'Jamur Enoki',     4000),
    ('t10', 'Tetelan Ayam',    5000),
    ('t11', 'Ceker',           2000);

-- Akun admin awal. SEGERA GANTI PASSWORD INI setelah login pertama!
INSERT INTO admin (username, password_hash, nama)
VALUES ('admin', crypt('admin123', gen_salt('bf')), 'Administrator');

COMMIT;

-- =====================================================================
-- CEK HASIL (jalankan terpisah kalau mau)
-- =====================================================================
-- SELECT * FROM menu ORDER BY id;
-- SELECT m.nama, string_agg(b.nama_bahan, ', ') AS bahan
--   FROM menu m JOIN bahan_menu b ON b.menu_id = m.id GROUP BY m.nama;
--
-- Contoh membuat pesanan:
-- INSERT INTO pesanan (nama_pelanggan, no_whatsapp, tipe_pesanan, metode_bayar)
--   VALUES ('Budi', '08123456789', 'Dine-in', 'Cash') RETURNING id;
-- INSERT INTO detail_pesanan (pesanan_id, menu_id, nama_item, level_pedas, harga_satuan, qty)
--   VALUES ('SBK-xxxxxx', 1, 'Seblak Cuanki (Pedas Lvl 2)', 2, 12000, 2);
-- SELECT * FROM v_status_pesanan;