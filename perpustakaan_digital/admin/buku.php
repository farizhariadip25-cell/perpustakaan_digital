<?php
session_start();
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

<?php include 'sidebar.php'; ?>

<div class="p-4 w-100">

<h3>Data Buku</h3>

<a href="dashboard.php" class="btn btn-secondary mb-2">← Dashboard</a>
<a href="tambah_buku.php" class="btn btn-primary mb-2">+ Tambah Buku</a>

<div class="card">
<div class="card-body">

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Foto</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku DESC");

while ($d = mysqli_fetch_array($data)) {
?>

<tr>
<td><?= $no++; ?></td>

<td>
<?php if ($d['foto']) { ?>
    <img src="../assets/img/<?= $d['foto']; ?>" width="60" height="80" style="object-fit:cover;">
<?php } else { ?>
    <span class="text-muted">Tidak ada</span>
<?php } ?>
</td>

<td><?= $d['judul']; ?></td>
<td><?= $d['penulis']; ?></td>
<td><?= $d['penerbit']; ?></td>
<td><?= $d['tahun_terbit']; ?></td>
<td><?= $d['stok']; ?></td>

<td>
<a href="edit_buku.php?id=<?= $d['id_buku']; ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="hapus_buku.php?id=<?= $d['id_buku']; ?>" 
   onclick="return confirm('Yakin ingin menghapus buku ini?')" 
   class="btn btn-danger btn-sm">
   Hapus
</a>
</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>
</div>

</body>
</html>