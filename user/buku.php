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

<a href="dashboard.php" class="btn btn-secondary mb-2">←dashboard</a>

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
include '../koneksi.php';

$no = 1;
$keyword = "";

if (isset($_GET['keyword'])) {
    // Amankan input dari karakter aneh
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
}

// Gunakan satu query saja yang mendukung pencarian
$query = "SELECT * FROM buku 
          WHERE judul LIKE '%$keyword%' 
          OR penulis LIKE '%$keyword%'";

$result = mysqli_query($koneksi, $query);

// Mulai perulangan (Gunakan $result agar sinkron dengan query di atas)
while($d = mysqli_fetch_array($result)){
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

<?php } // Penutup while ?>


</table>

</div>
</div>

</body>
</html>