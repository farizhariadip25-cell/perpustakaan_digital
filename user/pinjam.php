<?php
session_start();
include '../koneksi.php';

// 1. Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Silahkan login terlebih dahulu'); window.location='../login.php';</script>";
    exit;
}


// 2. Ambil ID Buku dari URL dan ID User dari Session
$id_buku = $_GET['id'];
$id_user = $_SESSION['id_user'];
$tgl_pinjam = date('Y-m-d');
$tgl_kembali = date('Y-m-d', strtotime('+7 days')); // Batas kembali 7 hari

// 3. Cek stok buku saat ini
$cek_stok = mysqli_query($koneksi, "SELECT stok FROM buku WHERE id_buku = '$id_buku'");
$buku = mysqli_fetch_array($cek_stok);

if ($buku['stok'] > 0) {
    // A. Masukkan data ke tabel peminjaman
    $query_pinjam = mysqli_query($koneksi, "INSERT INTO peminjaman (id_user, tanggal_pinjam, tanggal_kembali, status) 
                                           VALUES ('$id_user', '$tgl_pinjam', '$tgl_kembali', 'dipinjam')");
    
    // Ambil ID Peminjaman yang baru saja dibuat
    $id_pinjam = mysqli_insert_id($koneksi);

    if ($query_pinjam) {
        // B. Masukkan ke tabel detail_peminjaman (menghubungkan pinjam dan buku)
        mysqli_query($koneksi, "INSERT INTO detail_peminjaman (id_pinjam, id_buku, jumlah) 
                               VALUES ('$id_pinjam', '$id_buku', 1)");

        // C. LOGIKA PENGURANGAN STOK: Update tabel buku
        mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");

        echo "<script>alert('Berhasil meminjam buku! Stok telah berkurang.'); window.location='status.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses peminjaman.'); window.location='status.php';</script>";
    }
} else {
    // Jika stok 0 atau kurang
    echo "<script>alert('Maaf, stok buku sudah habis!'); window.location='status.php';</script>";
}
?>