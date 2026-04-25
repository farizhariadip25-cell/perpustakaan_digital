<?php
session_start();
include '../koneksi.php';

if(isset($_POST['submit'])){
mysqli_query($koneksi,"INSERT INTO users VALUES
(NULL,'$_POST[nama]','$_POST[username]',MD5('$_POST[password]'),'anggota',NOW())");

header("location:user.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah User</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">
<?php include 'sidebar.php'; ?>

<div class="container mt-4">

<h3>Tambah User</h3>

<a href="dashboard.php" class="btn btn-secondary mb-2">← Dashboard</a>

<form method="POST">
<input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<button name="submit" class="btn btn-success">Simpan</button>
<a href="user.php" class="btn btn-primary">Data User</a>
</form>

</div>
</div>

</body>
</html>