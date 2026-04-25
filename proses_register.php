<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = MD5($_POST['password']);

mysqli_query($koneksi, "INSERT INTO users (nama, username, password, role) 
VALUES ('$nama', '$username', '$password', 'anggota')");

echo "<script>alert('Registrasi berhasil!');window.location='login.php';</script>";
?>