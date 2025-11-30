<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = $koneksi->query("SELECT gambar FROM mahasiswa WHERE id=$id")->fetchArray(SQLITE3_ASSOC);

if ($data['gambar'] && file_exists("uploads/" . $data['gambar'])) {
    unlink("uploads/" . $data['gambar']);
}

$koneksi->exec("DELETE FROM mahasiswa WHERE id=$id");

header("Location: index.php");
?>
