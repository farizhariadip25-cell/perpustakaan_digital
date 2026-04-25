<?php
session_start();
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Data User</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">
<?php include 'sidebar.php'; ?>

<div class="p-4 w-100">

<h3>Data User</h3>

<a href="dashboard.php" class="btn btn-secondary mb-2">← Dashboard</a>
<a href="tambah_user.php" class="btn btn-primary mb-2">+ Tambah User</a>

<table class="table table-bordered">
<tr>
<th>No</th>
<th>Nama</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$data = mysqli_query($koneksi, "SELECT * FROM users");

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['username']; ?></td>
<td><?= $d['role']; ?></td>
<td>
<a href="hapus_user.php?id=<?= $d['id_user']; ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>