<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
<h2>Tambah Data Mahasiswa</h2>

<form action="proses_tambah.php" method="post" enctype="multipart/form-data">

    <label>NIM:</label>
    <input type="text" name="nim" class="form-control" required>

    <label>Nama:</label>
    <input type="text" name="nama" class="form-control" required>

    <label>Prodi:</label>
    <input type="text" name="prodi" class="form-control" required>

    <label>Alamat:</label>
    <input type="text" name="alamat" class="form-control" required>

    <label>Gambar:</label>
    <input type="file" name="gambar" class="form-control" required>

    <br>
    <button class="btn btn-success">Simpan</button>
</form>
</body>
</html>
