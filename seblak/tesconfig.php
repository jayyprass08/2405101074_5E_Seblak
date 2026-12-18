<?php
require_once 'config.php';

echo "<h2>Tes Koneksi Database</h2>";
echo "Berhasil terhubung ke PostgreSQL!<br>Database: " . htmlspecialchars($dbname) . "<br><br>";

$n = $koneksi->query("SELECT COUNT(*) FROM menu")->fetchColumn();
echo "Jumlah menu di tabel <b>menu</b>: " . (int)$n;
