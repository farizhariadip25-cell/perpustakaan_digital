<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'anggota') {
    header("location:../login.php");
    exit;
}

$halaman = basename($_SERVER['PHP_SELF']);
?>

<div class="bg-primary text-white p-3" style="width:250px; min-height:100vh;">

    <h4 class="text-center">User</h4>
    <p class="text-center small">Perpustakaan</p>
    <hr>

    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a href="dashboard.php" 
               class="nav-link text-white <?= ($halaman == 'dashboard.php') ? 'bg-dark rounded' : ''; ?>">
               Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="buku.php" 
               class="nav-link text-white <?= ($halaman == 'buku.php') ? 'bg-dark rounded' : ''; ?>">
               Pinjam Buku
            </a>
        </li>

    </ul>

    <hr>
    <div class="text-center">
        <small>Login sebagai:</small><br>
        <strong><?= $_SESSION['nama']; ?></strong>
    </div>

    <div class="mt-3">
        <a href="../logout.php" class="btn btn-danger w-100">Logout</a>
    </div>

</div>