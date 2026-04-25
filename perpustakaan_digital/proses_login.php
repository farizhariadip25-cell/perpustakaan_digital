<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = MD5($_POST['password']);

$data = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$user = mysqli_fetch_assoc($data);

if ($user) {

    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] == 'admin') {
        header("location:admin/dashboard.php");
    } else {
        header("location:user/dashboard.php");
    }

} else {
    echo "<script>alert('Login gagal!');window.location='login.php';</script>";
}
?>