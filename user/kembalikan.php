<?php
session_start();
include '../koneksi.php';

// Ambil ID Pinjam dari parameter URL (?id=...)
if (isset($_GET['id'])) {
    $id_pinjam = $_GET['id'];
    $tgl_kembali_sekarang = date('Y-m-d');

    // 1. Ambil detail buku untuk mengembalikan stok (stok bertambah saat dikembalikan)
    $query_detail = mysqli_query($koneksi, "SELECT id_buku, jumlah FROM detail_peminjaman WHERE id_pinjam = '$id_pinjam'");
    
    while ($row = mysqli_fetch_array($query_detail)) {
        $id_buku = $row['id_buku'];
        $qty = $row['jumlah'];
        
        // Update: Tambahkan stok buku kembali ke tabel buku
        mysqli_query($koneksi, "UPDATE buku SET stok = stok + $qty WHERE id_buku = '$id_buku'");
    }

    // 2. Update status di tabel peminjaman menjadi 'dikembalikan'
    $update_status = mysqli_query($koneksi, "UPDATE peminjaman SET status = 'dikembalikan' WHERE id_pinjam = '$id_pinjam'");

    // 3. Masukkan record ke tabel pengembalian sebagai riwayat transaksi
    // Anda bisa menambahkan logika hitung denda di sini jika diperlukan
    $insert_pengembalian = mysqli_query($koneksi, "INSERT INTO pengembalian (id_pinjam, tanggal_kembali, denda) 
                                                  VALUES ('$id_pinjam', '$tgl_kembali_sekarang', 0)");

    if ($update_status && $insert_pengembalian) {
        echo "<script>
                alert('Buku berhasil dikembalikan!');
                window.location='peminjaman.php'; 
              </script>";
    } else {
        echo "<script>
                alert('Gagal memproses pengembalian: " . mysqli_error($koneksi) . "');
                window.location='peminjaman.php';
              </script>";
    }
} else {
    // Jika tidak ada ID yang dikirim, lempar kembali ke halaman daftar
    header("location:peminjaman.php");
}
?>
