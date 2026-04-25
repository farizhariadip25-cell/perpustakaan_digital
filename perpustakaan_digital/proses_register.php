<?php
include 'koneksi.php';

if (!isset($_POST['username'], $_POST['password'], $_POST['nama'])) {
    echo "Akses tidak valid!";
    exit;
}

$username = $_POST['username'];
$password = md5($_POST['password']);
$nama     = $_POST['nama'];
$role     = 'user';

$query = mysqli_query($koneksi, "INSERT INTO user (username, password, nama, role) 
VALUES ('$username', '$password', '$nama', '$role')");

if ($query) {
    echo "<script>
        alert('Registrasi berhasil!');
        window.location='login.php';
    </script>";
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>
