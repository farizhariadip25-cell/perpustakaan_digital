<?php
session_start();
include '../koneksi.php';

// cek login
if (!isset($_SESSION['id_user'])) {
    header("location:../login.php");
    exit;
}

$id_buku = $_GET['id'];
$id_user = $_SESSION['id_user'];

// cek stok dulu
$cek = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id_buku'");
$buku = mysqli_fetch_array($cek);

if ($buku['stok'] <= 0) {
    echo "<script>alert('Stok buku habis'); window.location='buku.php';</script>";
    exit;
}

// tanggal
$tanggal_pinjam = date('Y-m-d');
$tanggal_kembali = date('Y-m-d', strtotime('+7 days'));

// insert ke peminjaman
mysqli_query($koneksi, "INSERT INTO peminjaman 
(id_user, tanggal_pinjam, tanggal_kembali, status) 
VALUES 
('$id_user','$tanggal_pinjam','$tanggal_kembali','dipinjam')");

// ambil id terakhir
$id_pinjam = mysqli_insert_id($koneksi);

// insert detail
mysqli_query($koneksi, "INSERT INTO detail_peminjaman 
(id_pinjam, id_buku, jumlah) 
VALUES 
('$id_pinjam','$id_buku','1')");

// kurangi stok
mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");

// redirect
header("location:status.php");
?>