<?php
session_start();
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Pinjam Buku</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

<?php include 'sidebar.php'; ?>

<div class="p-4 w-100">

<h3>Daftar Buku</h3>

<a href="dashboard.php" class="btn btn-secondary mb-2">← Dashboard</a>

<table class="table table-bordered">
<tr>
<th>No</th>
<th>Foto</th>
<th>Judul</th>
<th>Penulis</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$data = mysqli_query($koneksi,"SELECT * FROM buku");

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>

<td>
<?php if($d['foto']){ ?>
<img src="../assets/img/<?= $d['foto']; ?>" width="60">
<?php } ?>
</td>

<td><?= $d['judul']; ?></td>
<td><?= $d['penulis']; ?></td>
<td><?= $d['stok']; ?></td>

<td>
<?php if($d['stok'] > 0){ ?>
<a href="pinjam.php?id=<?= $d['id_buku']; ?>" class="btn btn-primary btn-sm">
Pinjam
</a>
<?php } else { ?>
<span class="text-danger">Habis</span>
<?php } ?>
</td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>