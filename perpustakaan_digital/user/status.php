<?php
session_start();
include '../koneksi.php';

// cek login
if (!isset($_SESSION['id_user'])) {
    header("location:../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status Peminjaman</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

<?php include 'sidebar.php'; ?>

<div class="p-4 w-100">

<h3>Status Peminjaman</h3>

<a href="dashboard.php" class="btn btn-secondary mb-3">← Dashboard</a>

<div class="card">
<div class="card-body">

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>No</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$data = mysqli_query($koneksi,"
SELECT p.*, b.judul 
FROM peminjaman p
JOIN detail_peminjaman d ON p.id_pinjam = d.id_pinjam
JOIN buku b ON d.id_buku = b.id_buku
WHERE p.id_user = '$id_user'
ORDER BY p.id_pinjam DESC
");

while ($d = mysqli_fetch_array($data)) {
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['judul']; ?></td>
<td><?= $d['tanggal_pinjam']; ?></td>
<td><?= $d['tanggal_kembali']; ?></td>

<td>
<?php if ($d['status'] == 'dipinjam') { ?>
    <span class="badge bg-warning text-dark">Dipinjam</span>
<?php } else { ?>
    <span class="badge bg-success">Dikembalikan</span>
<?php } ?>
</td>

<td>
<?php if ($d['status'] == 'dipinjam') { ?>
<a href="kembali.php?id=<?= $d['id_pinjam']; ?>" 
   onclick="return confirm('Kembalikan buku ini?')" 
   class="btn btn-success btn-sm">
   Kembalikan
</a>
<?php } else { ?>
<span class="text-muted">Selesai</span>
<?php } ?>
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