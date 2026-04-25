<?php
session_start();
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
<?php include 'sidebar.php'; ?>

<div class="p-4 w-100">

<h3>Data Transaksi</h3>

<a href="dashboard.php" class="btn btn-secondary mb-2">← Dashboard</a>
<!-- Tombol Print -->
<button onclick="window.print()" class="btn btn-success mb-2">Print Laporan</button>
<div class="mb-2">
<table class="table table-bordered">
<tr>
<th>No</th>
<th>Nama User</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
</tr>
<?php
$no=1;

$data = mysqli_query($koneksi,"
SELECT peminjaman.*, users.nama 
FROM peminjaman
JOIN users ON peminjaman.id_user = users.id_user
");

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['tanggal_pinjam']; ?></td>
<td><?= $d['tanggal_kembali']; ?></td>
<td><?= $d['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>