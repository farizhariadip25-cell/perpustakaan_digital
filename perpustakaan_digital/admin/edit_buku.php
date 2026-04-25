<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['submit'])) {

mysqli_query($koneksi, "UPDATE buku SET
judul='$_POST[judul]',
penulis='$_POST[penulis]',
penerbit='$_POST[penerbit]',
tahun_terbit='$_POST[tahun]',
stok='$_POST[stok]'
WHERE id_buku='$id'");

header("location:buku.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Buku</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

<?php include 'sidebar.php'; ?>

<div class="container mt-4">

<h3>Edit Buku</h3>

<a href="dashboard.php" class="btn btn-secondary mb-2">← Dashboard</a>

<form method="POST">

<input type="text" name="judul" value="<?= $d['judul']; ?>" class="form-control mb-2">
<input type="text" name="penulis" value="<?= $d['penulis']; ?>" class="form-control mb-2">
<input type="text" name="penerbit" value="<?= $d['penerbit']; ?>" class="form-control mb-2">
<input type="number" name="tahun" value="<?= $d['tahun_terbit']; ?>" class="form-control mb-2">
<input type="number" name="stok" value="<?= $d['stok']; ?>" class="form-control mb-2">

<button name="submit" class="btn btn-warning">Update</button>
<a href="buku.php" class="btn btn-primary">Data Buku</a>

</form>

</div>
</div>

</body>
</html>