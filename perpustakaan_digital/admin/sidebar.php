<?php
// WAJIB di setiap halaman sebelum include
if (!isset($_SESSION)) {
    session_start();
}

// Proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit;
}

// Ambil nama file aktif
$halaman = basename($_SERVER['PHP_SELF']);
?>

<div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">

    <!-- LOGO / TITLE -->
    <h4 class="text-center"> Admin</h4>
    <p class="text-center small">Perpustakaan Digital</p>
    <hr>

    <!-- MENU -->
    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a href="dashboard.php" 
               class="nav-link text-white <?= ($halaman == 'dashboard.php') ? 'bg-primary rounded' : ''; ?>">
                Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="buku.php" 
               class="nav-link text-white <?= ($halaman == 'buku.php') ? 'bg-primary rounded' : ''; ?>">
                Data Buku
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="user.php" 
               class="nav-link text-white <?= ($halaman == 'user.php') ? 'bg-primary rounded' : ''; ?>">
                Data User
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="transaksi.php" 
               class="nav-link text-white <?= ($halaman == 'transaksi.php') ? 'bg-primary rounded' : ''; ?>">
                Transaksi
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="laporan.php" 
               class="nav-link text-white <?= ($halaman == 'laporan.php') ? 'bg-primary rounded' : ''; ?>">
               Laporan
            </a>
        </li>
        

    </ul>

    <!-- USER INFO -->
    <hr>
    <div class="text-center">
        <small>Login sebagai:</small><br>
        <strong><?= $_SESSION['nama']; ?></strong>
    </div>

    <!-- LOGOUT -->
    <div class="mt-3">
        <a href="../logout.php" class="btn btn-danger w-100">Logout</a>
    </div>

</div>