<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = $koneksi->query("SELECT * FROM mahasiswa WHERE id=$id")->fetchArray(SQLITE3_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
<h2>Edit Data Mahasiswa</h2>

<form action="proses_edit.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $data['id'] ?>">

<label>NIM:</label>
<input type="text" name="nim" class="form-control" value="<?= $data['nim'] ?>">

<label>Nama:</label>
<input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>">

<label>Prodi:</label>
<input type="text" name="prodi" class="form-control" value="<?= $data['prodi'] ?>">

<label>Alamat:</label>
<input type="text" name="alamat" class="form-control" value="<?= $data['alamat'] ?>">

<label>Gambar Lama:</label><br>
<img src="uploads/<?= $data['gambar'] ?>" width="80"><br><br>

<label>Ganti Gambar (opsional):</label>
<input type="file" name="gambar" class="form-control">

<br>
<button class="btn btn-success">Update</button>
</form>

</body>
</html>
