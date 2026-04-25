<?php
session_start();
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard User</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

<?php include 'sidebar.php'; ?>

<div class="flex-grow-1">

<nav class="navbar bg-light shadow-sm">
<div class="container-fluid">
<span class="navbar-brand">Dashboard User</span>
</div>
</nav>

<div class="container mt-4">

<h3>Selamat datang, <?= $_SESSION['nama']; ?> </h3>
<p>Silakan pilih menu untuk memulai peminjaman buku.</p>

<div class="row mt-4">

<div class="col-md-6">
<div class="card bg-primary text-white">
<div class="card-body">
<h5>Pinjam Buku</h5>
<p>Lihat dan pinjam buku yang tersedia</p>
<a href="buku.php" class="btn btn-light">Masuk</a>
</div>
</div>
</div>

<div class="col-md-6">
<div class="card bg-success text-white">
<div class="card-body">
<h5>Status Pinjaman</h5>
<p>Lihat buku yang sedang dipinjam</p>
<a href="#" class="btn btn-light">Lihat</a>
</div>
</div>
</div>

</div>

</div>
</div>

</div>

</body>
</html>