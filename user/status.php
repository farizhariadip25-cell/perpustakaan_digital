<?php
session_start();
include '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("location:../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Ambil data pinjaman (Gunakan JOIN jika ingin menampilkan judul buku, bukan hanya ID)
$query = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_user='$id_user'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status Pinjaman</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Status Pinjaman Saya</h3>
        <a href="dashboard.php" class="btn btn-secondary btn-sm"> Kembali ke Dashboard</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    while($data = mysqli_fetch_assoc($query)) { 
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['tanggal_pinjam']; ?></td>
                        <td><?= $data['tanggal_kembali']; ?></td>
                        <td>
                            <?php if ($data['status'] == 'dipinjam') { ?>
                                <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                            <?php } else { ?>
                                <span class="badge bg-success">Sudah Dikembalikan</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($data['status'] == 'dipinjam') { ?>
                                <a href="pengembalian.php?id=<?= $data['id_pinjam']; ?>" 
                                   class="btn btn-success btn-sm w-100" 
                                   onclick="return confirm('Yakin ingin mengembalikan buku ini?')">
                                   Kembalikan
                                </a>
                            <?php } else { ?>
                                <button class="btn btn-outline-secondary btn-sm w-100" disabled>Selesai</button>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            
            <?php if (mysqli_num_rows($query) == 0) { ?>
                <div class="alert alert-info text-center">Anda belum memiliki riwayat peminjaman.</div>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html>
