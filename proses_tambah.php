<?php
include 'koneksi.php';

$nim    = $_POST['nim'];
$nama   = $_POST['nama'];
$prodi  = $_POST['prodi'];
$alamat = $_POST['alamat'];

$gambar = "";


if (!is_dir("uploads")) {
    mkdir("uploads", 0777, true);
}

if (!empty($_FILES['gambar']['name'])) {
    $gambar = time() . "_" . $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $gambar);
}

$koneksi->exec("INSERT INTO mahasiswa (nim, nama, prodi, alamat, gambar)
                VALUES ('$nim', '$nama', '$prodi', '$alamat', '$gambar')");

header("Location: index.php");
?>
