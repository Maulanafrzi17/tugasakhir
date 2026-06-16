<?php
include 'config/koneksi.php';

$hasil = null;
$nik_input = '';

if (isset($_GET['nik'])) {
    $nik_input = mysqli_real_escape_string($conn, $_GET['nik']);
    $hasil = mysqli_query($conn, "
        SELECT jenis_surat, tanggal_pengajuan, status, file_pdf
        FROM pengajuan_surat
        WHERE nik='$nik_input'
        ORDER BY tanggal_pengajuan DESC
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cek Status Surat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f7fb; }
.header {
    background:#0b2d5c;
    color:#fff;
    padding:15px 30px;
}
</style>
</head>
<body>

<!-- HEADER -->
<div class="header d-flex justify-content-between align-items-center">
  <img src="assets/img/logo.png" alt="Logo Desa" height="45">
  <h5 class="mb-0">DESA KEBONAGUNG</h5>
  <a href="index.php" class="btn btn-light btn-sm">Beranda</a>
</div>

<!-- CONTENT -->
<div class="container mt-4">
<div class="card shadow">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">📄 Cek Status Surat</h4>
</div>

<form method="get" class="row g-2 mb-4">
  <div class="col-md-9">
    <input type="text" name="nik" class="form-control"
           placeholder="Masukkan NIK"
           value="<?= htmlspecialchars($nik_input) ?>" required>
  </div>
  <div class="col-md-3">
    <button class="btn btn-primary w-100">Cek Status</button>
  </div>
</form>

<?php if ($hasil && mysqli_num_rows($hasil) > 0): ?>
<table class="table table-bordered table-striped align-middle">
<thead class="table-dark text-center">
<tr>
  <th>No</th>
  <th>Jenis Surat</th>
  <th>Tanggal</th>
  <th>Status</th>
  <th>File Surat</th>
</tr>
</thead>
<tbody>

<?php $no=1; while($r=mysqli_fetch_assoc($hasil)): ?>
<tr>
<td class="text-center"><?= $no++ ?></td>
<td><?= $r['jenis_surat'] ?></td>
<td><?= $r['tanggal_pengajuan'] ?></td>
<td class="text-center">
<span class="badge bg-<?=
$r['status']=='Menunggu'?'warning':
($r['status']=='Diproses'?'info':'success')
?>">
<?= $r['status'] ?>
</span>
</td>
<td class="text-center">
<?php if (!empty($r['file_pdf'])): ?>
<a href="upload/surat/<?= $r['file_pdf'] ?>"
   target="_blank"
   class="btn btn-success btn-sm">
   Unduh PDF
</a>
<?php else: ?>
<span class="text-muted">Belum tersedia</span>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

<?php elseif (isset($_GET['nik'])): ?>
<div class="alert alert-warning text-center">
❌ Data surat dengan NIK tersebut tidak ditemukan
</div>
<?php endif; ?>

</div>
</div>
</div>

</body>
</html>
