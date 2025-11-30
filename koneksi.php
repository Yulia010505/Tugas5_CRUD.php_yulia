<?php
$koneksi = new SQLite3('sika.db');


$koneksi->exec("CREATE TABLE IF NOT EXISTS mahasiswa (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nim TEXT,
    nama TEXT,
    prodi TEXT,
    alamat TEXT,
    gambar TEXT
)");
?>
