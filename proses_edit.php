<?php
include 'koneksi.php';

$id     = $_POST['id'];
$nim    = $_POST['nim'];
$nama   = $_POST['nama'];
$prodi  = $_POST['prodi'];
$alamat = $_POST['alamat'];

$gambar_baru = $_FILES['gambar']['name'];
$gambar_lama = $koneksi->query("SELECT gambar FROM mahasiswa WHERE id=$id")->fetchArray(SQLITE3_ASSOC)['gambar'];

if (!is_dir("uploads")) {
    mkdir("uploads", 0777, true);
}

if ($gambar_baru != "") {
    $nama_file = time() . "_" . $gambar_baru;
    move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $nama_file);

    if ($gambar_lama && file_exists("uploads/" . $gambar_lama)) {
        unlink("uploads/" . $gambar_lama);
    }
} else {
    $nama_file = $gambar_lama;
}

$koneksi->exec("UPDATE mahasiswa SET 
    nim='$nim',
    nama='$nama',
    prodi='$prodi',
    alamat='$alamat',
    gambar='$nama_file'
    WHERE id=$id
");

header("Location: index.php");
?>
