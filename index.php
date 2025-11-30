<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h2 class="mb-3">DATA MAHASISWA</h2>
<a href="tambah.php" class="btn btn-primary mb-3">Tambah Data</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>Alamat</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>

<?php
$result = $koneksi->query("SELECT * FROM mahasiswa ORDER BY id DESC");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
?>
<tr>
    <td><?= $row['nim'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['prodi'] ?></td>
    <td><?= $row['alamat'] ?></td>
    <td>
        <?php if ($row['gambar']) { ?>
            <img src="uploads/<?= $row['gambar'] ?>" width="70">
        <?php } ?>
    </td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
