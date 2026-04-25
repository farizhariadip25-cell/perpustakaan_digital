<?php
session_start();
include '../koneksi.php';

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan</title>
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">

<style>
/* SEMUA TAMPILAN NORMAL */
.no-print {
    display: block;
}

/* MODE PRINT */
@media print {
    .no-print, .sidebar {
        display: none !important;
    }

    body {
        margin: 0;
    }

    .print-area {
        width: 100%;
    }
}
</style>

</head>
<body>

<div class="d-flex">

<!-- SIDEBAR (DIHILANGKAN SAAT PRINT) -->
<div class="sidebar no-print">
<?php include 'sidebar.php'; ?>
</div>

<div class="p-4 w-100 print-area">

<!-- FILTER (TIDAK IKUT PRINT) -->
<div class="no-print">
<h3>Laporan Peminjaman Buku</h3>

<form method="GET" class="row mb-3">

<div class="col-md-3">
<select name="bulan" class="form-control">
<?php for($i=1;$i<=12;$i++){ ?>
<option value="<?= sprintf('%02d',$i); ?>" <?= ($bulan==$i)?'selected':'' ?>>
<?= date("F", mktime(0,0,0,$i,1)) ?>
</option>
<?php } ?>
</select>
</div>

<div class="col-md-3">
<input type="number" name="tahun" class="form-control" value="<?= $tahun ?>">
</div>

<div class="col-md-3">
<button class="btn btn-primary">Tampilkan</button>
<button type="button" onclick="window.print()" class="btn btn-success">Print</button>
</div>

</form>
</div>

<!-- ISI LAPORAN (INI YANG AKAN DI PRINT) -->
<div class="text-center mb-4">
<h4>LAPORAN PEMINJAMAN BUKU</h4>
<p>Bulan: <?= date("F", mktime(0,0,0,$bulan,1)); ?> <?= $tahun; ?></p>
<hr>
</div>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
</tr>

<?php
$no = 1;

$data = mysqli_query($koneksi,"
SELECT p.*, u.nama, b.judul
FROM peminjaman p
JOIN users u ON p.id_user = u.id_user
JOIN detail_peminjaman d ON p.id_pinjam = d.id_pinjam
JOIN buku b ON d.id_buku = b.id_buku
WHERE MONTH(p.tanggal_pinjam) = '$bulan'
AND YEAR(p.tanggal_pinjam) = '$tahun'
");

while($d = mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['judul']; ?></td>
<td><?= $d['tanggal_pinjam']; ?></td>
<td><?= $d['tanggal_kembali']; ?></td>
<td><?= $d['status']; ?></td>
</tr>

<?php } ?>

</table>

<?php
$total = mysqli_query($koneksi,"
SELECT COUNT(*) as jumlah 
FROM peminjaman
WHERE MONTH(tanggal_pinjam) = '$bulan'
AND YEAR(tanggal_pinjam) = '$tahun'
");

$t = mysqli_fetch_array($total);
?>

<p><b>Total Transaksi: <?= $t['jumlah']; ?></b></p>

<br><br>
<div style="width:300px; float:right; text-align:center;">
<p>Admin</p>
<br><br><br>
<p>(_____________________)</p>
</div>

</div>
</div>

</body>
</html>