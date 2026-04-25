<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
        <h4 class="text-center">Admin</h4>
        <hr>

        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="dashboard.php" class="nav-link text-white">Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="buku.php" class="nav-link text-white">Data Buku</a>
            </li>
            <li class="nav-item mb-2">
                <a href="user.php" class="nav-link text-white">Data User</a>
            </li>
            <li class="nav-item mb-2">
                <a href="transaksi.php" class="nav-link text-white">Transaksi</a>
            </li>
            <li class="nav-item mb-2">
                <a href="laporan.php" class="nav-link text-white">Laporan</a>
            </li>
            <li class="nav-item mt-3">
                <a href="../logout.php" class="btn btn-danger w-100">Logout</a>
            </li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="flex-grow-1">

        <!-- NAVBAR -->
        <nav class="navbar navbar-light bg-light shadow-sm">
            <div class="container-fluid">
                <span class="navbar-brand">Dashboard Admin</span>
                <span>Halo, <?php echo $_SESSION['nama']; ?></span>
            </div>
        </nav>

        <!-- ISI -->
        <div class="container mt-4">

            <h3>Dashboard</h3>
            <p>Selamat datang di halaman admin.</p>

            <!-- CARD STATISTIK -->
            <div class="row mt-4">

                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5>Total Buku</h5>
                            <h3>0</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5>Total User</h5>
                            <h3>0</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5>Total Transaksi</h5>
                            <h3>0</h3>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>