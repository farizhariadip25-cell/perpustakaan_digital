<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['submit'])) {
    $judul    = $_POST['judul'];
    $penulis  = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun    = $_POST['tahun'];
    $stok     = $_POST['stok'];

    $foto_nama = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];

    // Jika user mengupload foto baru
    if ($foto_nama != "") {
        $ekstensi_boleh = array('png', 'jpg', 'jpeg');
        $x = explode('.', $foto_nama);
        $ekstensi = strtolower(end($x));
        $nama_foto_baru = rand(1, 999) . '_' . $foto_nama;

        if (in_array($ekstensi, $ekstensi_boleh)) {
            // Hapus foto lama agar folder tidak penuh
            if ($d['foto'] && file_exists("../assets/img/" . $d['foto'])) {
                unlink("../assets/img/" . $d['foto']);
            }

            // Upload foto baru
            move_uploaded_file($foto_tmp, '../assets/img/' . $nama_foto_baru);

            // Update database dengan foto baru
            mysqli_query($koneksi, "UPDATE buku SET 
                judul='$judul', penulis='$penulis', penerbit='$penerbit', 
                tahun_terbit='$tahun', stok='$stok', foto='$nama_foto_baru' 
                WHERE id_buku='$id'");
        }
    } else {
        // Jika tidak ganti foto, update data teks saja
        mysqli_query($koneksi, "UPDATE buku SET 
            judul='$judul', penulis='$penulis', penerbit='$penerbit', 
            tahun_terbit='$tahun', stok='$stok' 
            WHERE id_buku='$id'");
    }

    header("location:buku.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>

    <div class="container mt-4">
        <h3>Edit Buku</h3>
        <a href="buku.php" class="btn btn-secondary mb-2">← Kembali</a>

        <div class="card p-4">
            <!-- Form hanya satu dan harus pakai enctype -->
            <form method="POST" enctype="multipart/form-data">
                <label>Judul Buku</label>
                <input type="text" name="judul" value="<?= $d['judul']; ?>" class="form-control mb-2" required>
                
                <label>Penulis</label>
                <input type="text" name="penulis" value="<?= $d['penulis']; ?>" class="form-control mb-2">
                
                <label>Penerbit</label>
                <input type="text" name="penerbit" value="<?= $d['penerbit']; ?>" class="form-control mb-2">
                
                <label>Tahun Terbit</label>
                <input type="number" name="tahun" value="<?= $d['tahun_terbit']; ?>" class="form-control mb-2">
                
                <label>Stok</label>
                <input type="number" name="stok" value="<?= $d['stok']; ?>" class="form-control mb-2">

                <label class="mt-2">Foto Saat Ini:</label><br>
                <?php if($d['foto']): ?>
                    <img src="../assets/img/<?= $d['foto']; ?>" width="100" class="mb-2 border">
                <?php else: ?>
                    <p class="text-muted">Tidak ada foto</p>
                <?php endif; ?>
                
                <input type="file" name="foto" class="form-control mb-3">
                <small class="text-danger">*Kosongkan jika tidak ingin mengubah foto</small><br><br>

                <button name="submit" type="submit" class="btn btn-warning">Simpan Perubahan</button>
                <a href="buku.php" class="btn btn-primary">Batal</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
