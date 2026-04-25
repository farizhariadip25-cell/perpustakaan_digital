<?php
session_start();
include '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("location:../login.php");
    exit;
}

// Cek apakah ada ID pinjam yang dikirim melalui URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID Peminjaman tidak ditemukan!'); window.location='pinjam.php';</script>";
    exit;
}

$id_pinjam = $_GET['id'];
$tgl_kembali_realitas = date('Y-m-d'); // Tanggal hari ini (saat buku dikembalikan)
$denda_per_hari = 1000; // Atur besaran denda di sini

// 1. Ambil data peminjaman untuk cek jatuh tempo dan status
$query_pinjam = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_pinjam = '$id_pinjam'");
$data_pinjam  = mysqli_fetch_array($query_pinjam);

// Jika data tidak ditemukan atau sudah dikembalikan sebelumnya
if (!$data_pinjam) {
    die("Data peminjaman tidak ditemukan.");
}

if ($data_pinjam['status'] == 'dikembalikan') {
    echo "<script>alert('Buku ini sudah pernah dikembalikan!'); window.location='pinjam.php';</script>";
    exit;
}

// 2. Hitung Denda (Jika terlambat)
$tgl_jatuh_tempo = $data_pinjam['tanggal_kembali'];
$denda = 0;

if (strtotime($tgl_kembali_realitas) > strtotime($tgl_jatuh_tempo)) {
    $selisih_detik = strtotime($tgl_kembali_realitas) - strtotime($tgl_jatuh_tempo);
    $selisih_hari   = floor($selisih_detik / (60 * 60 * 24));
    $denda          = $selisih_hari * $denda_per_hari;
}

// 3. Mulai Proses Update ke Database
// Kita gunakan mysqli_begin_transaction agar jika salah satu query gagal, semua dibatalkan (aman)
mysqli_begin_transaction($koneksi);

try {
    // A. Update status di tabel peminjaman
    mysqli_query($koneksi, "UPDATE peminjaman SET status = 'dikembalikan' WHERE id_pinjam = '$id_pinjam'");

    // B. Input data ke tabel pengembalian
    mysqli_query($koneksi, "INSERT INTO pengembalian (id_pinjam, tanggal_kembali, denda) 
                            VALUES ('$id_pinjam', '$tgl_kembali_realitas', '$denda')");

    // C. Ambil detail buku yang dipinjam untuk mengembalikan stok
    $query_detail = mysqli_query($koneksi, "SELECT id_buku, jumlah FROM detail_peminjaman WHERE id_pinjam = '$id_pinjam'");
    
    while ($detail = mysqli_fetch_array($query_detail)) {
        $id_buku = $detail['id_buku'];
        $jumlah  = $detail['jumlah'];

        // D. Tambahkan kembali stok buku
        mysqli_query($koneksi, "UPDATE buku SET stok = stok + $jumlah WHERE id_buku = '$id_buku'");
    }

    // Jika semua query berhasil, simpan permanen
    mysqli_commit($koneksi);

    if ($denda > 0) {
        echo "<script>alert('Buku berhasil dikembalikan. Terlambat $selisih_hari hari, Denda: Rp " . number_format($denda) . "'); window.location='pinjam.php';</script>";
    } else {
        echo "<script>alert('Buku berhasil dikembalikan tepat waktu!'); window.location='pinjam.php';</script>";
    }

} catch (Exception $e) {
    // Jika ada yang error, batalkan semua perubahan
    mysqli_rollback($koneksi);
    echo "<script>alert('Gagal memproses pengembalian: " . $e->getMessage() . "'); window.location='pinjam.php';</script>";
}
?>
