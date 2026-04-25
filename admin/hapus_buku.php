<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];

// 1. Cek apakah buku masih dipinjam (status belum dikembalikan)
$cek = mysqli_query($koneksi, "
    SELECT * FROM detail_peminjaman dp
    JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman
    WHERE dp.id_buku = '$id' AND p.status = 'dipinjam'
");

if (mysqli_num_rows($cek) > 0) {
    // Jika masih dipinjam, batalkan hapus
    header("location:buku.php?pesan=gagal_hapus_masih_dipinjam");
    exit;
}

// 2. Ambil nama foto
$query_foto = mysqli_query($koneksi, "SELECT foto FROM buku WHERE id_buku = '$id'");
$data_foto = mysqli_fetch_array($query_foto);
$foto = $data_foto['foto'];

// 3. Hapus data buku
$hapus = mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku = '$id'");

if ($hapus) {
    // Hapus file foto
    if ($foto != "" && file_exists("../assets/img/" . $foto)) {
        unlink("../assets/img/" . $foto);
    }
    header("location:buku.php?pesan=hapus_berhasil");
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>