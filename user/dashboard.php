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
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form action="buku.php" method="get">
                    <div class="input-group">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari judul buku atau penulis..." autocomplete="off">
                        <button class="btn btn-primary" type="submit">Cari Buku</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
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
<a href="status.php" class="btn btn-light">Lihat</a>
</div>
</div>
</div>

</div>

</div>
</div>

</div>
<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">coppyright© 2026 by fariz 12 PPLG</p>
</footer>
</body>
</html>