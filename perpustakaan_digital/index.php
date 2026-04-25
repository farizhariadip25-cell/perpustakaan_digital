<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan Digital</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand"> Perpustakaan</a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#fitur">Fitur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>
                <li class="nav-item ms-2">
                    <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
                </li>
                <li class="nav-item ms-2">
                    <a href="register.php" class="btn btn-warning btn-sm">Register</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO / JUDUL UTAMA -->
<div class="bg-light text-center py-5">
    <div class="container">
        <h1 class="fw-bold">Selamat Datang di Perpustakaan Digital</h1>
        <p class="lead">Sistem peminjaman buku online yang cepat dan mudah</p>
        <a href="register.php" class="btn btn-primary btn-lg">Mulai Sekarang</a>
    </div>
</div>

<!-- FITUR -->
<section id="fitur" class="py-5">
    <div class="container text-center">
        <h2 class="mb-4">Fitur Utama</h2>
        <div class="row">

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h4> Peminjaman Buku</h4>
                    <p>Pinjam buku dengan mudah secara digital</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h4> Pencarian Buku</h4>
                    <p>Cari buku berdasarkan judul atau penulis</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h4> Admin Panel</h4>
                    <p>Kelola buku dan anggota dengan mudah</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- TENTANG -->
<section id="tentang" class="bg-light py-5">
    <div class="container text-center">
        <h2>Tentang Sistem</h2>
        <p>
            Perpustakaan Digital adalah aplikasi berbasis web yang membantu
            proses peminjaman buku menjadi lebih cepat, efisien, dan modern.
        </p>
    </div>
</section>

<!-- KONTAK -->
<section id="kontak" class="py-5">
    <div class="container text-center">
        <h2>Kontak</h2>
        <p>Email: perpustakaan@email.com</p>
        <p>Telp: 0812-xxxx-xxxx</p>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">© 2026 Perpustakaan Digital</p>
</footer>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>