<?php
session_start();
include '../koneksi.php';

if (isset($_POST['submit'])) {

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    // upload foto
    $nama_file = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if ($nama_file != "") {
        // rename biar tidak bentrok
        $nama_baru = time() . "_" . $nama_file;
        move_uploaded_file($tmp, "../assets/img/" . $nama_baru);
    } else {
        $nama_baru = NULL;
    }

    // INSERT FIX
    mysqli_query($koneksi, "INSERT INTO buku 
    (judul, penulis, penerbit, tahun_terbit, stok, foto) 
    VALUES 
    ('$judul','$penulis','$penerbit','$tahun','$stok','$nama_baru')");

    header("location:buku.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Buku</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

<?php include 'sidebar.php'; ?>

<div class="container mt-4">

<h3>Tambah Buku</h3>

<a href="dashboard.php" class="btn btn-secondary mb-2">← Dashboard</a>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="judul" class="form-control mb-2" placeholder="Judul" required>
<input type="text" name="penulis" class="form-control mb-2" placeholder="Penulis">
<input type="text" name="penerbit" class="form-control mb-2" placeholder="Penerbit">
<input type="number" name="tahun" class="form-control mb-2" placeholder="Tahun">
<input type="number" name="stok" class="form-control mb-2" placeholder="Stok">

<label>Foto Buku</label>
<input type="file" name="foto" class="form-control mb-3">

<button name="submit" class="btn btn-success">Simpan</button>
<a href="buku.php" class="btn btn-primary">Data Buku</a>

</form>

</div>
</div>

</body>
</html>