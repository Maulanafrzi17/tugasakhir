<?php
include '../config/koneksi.php';


if (isset($_POST['simpan'])) {
    // Ambil data dari form
    $nik = trim($_POST['nik']);
    $no_kk = trim($_POST['no_kk']);
    $nama = trim($_POST['nama']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = $_POST['agama'];
    $alamat = $_POST['alamat'];
    $status_perkawinan = $_POST['status_perkawinan'];
    $pekerjaan = $_POST['pekerjaan'];
    $kewarganegaraan = $_POST['kewarganegaraan'];

    // Validasi: cek apakah NIK sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM warga WHERE nik='$nik'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('NIK sudah terdaftar!');</script>";
    } else {
        // Simpan ke database
        $query = "INSERT INTO warga 
            (nik, no_kk, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, agama, alamat, status_perkawinan, pekerjaan, kewarganegaraan)
            VALUES 
            ('$nik', '$no_kk', '$nama', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$agama', '$alamat', '$status_perkawinan', '$pekerjaan', '$kewarganegaraan')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>
                alert('✅ Data warga berhasil disimpan!');
                window.location='data_warga.php';
            </script>";
            exit;
        } else {
            echo "<div class='alert alert-danger text-center mt-3'>
                    Gagal menyimpan data: " . mysqli_error($conn) . "
                  </div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data Warga</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body { background-color: #f4f7fc; }
      .navbar { background-color: #001f4d; }
      .navbar-brand { color: #fff; font-weight: bold; }
      .card-header { background-color: #001f4d; color: white; }
      .btn-primary { background-color: #001f4d; border: none; }
      .btn-primary:hover { background-color: #003399; }
      .container { max-width: 850px; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand">Tambah Data Warga</a>
    <a href="data_warga.php" class="btn btn-outline-light btn-sm">Kembali</a>
  </div>
</nav>

<!-- Konten -->
<div class="container mt-4">
  <div class="card shadow-lg border-0">
    <div class="card-header">
      <h5 class="mb-0">Form Tambah Warga</h5>
    </div>
    <div class="card-body">
      <form method="post">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">NIK <span class="text-danger">*</span></label>
            <input type="number" name="nik" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">No KK <span class="text-danger">*</span></label>
            <input type="number" name="no_kk" class="form-control" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
            <select name="jenis_kelamin" class="form-select" required>
              <option value="">-- Pilih --</option>
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Agama</label>
            <input type="text" name="agama" class="form-control">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" class="form-control">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="2"></textarea>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Status Perkawinan</label>
            <input type="text" name="status_perkawinan" class="form-control">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Pekerjaan</label>
            <input type="text" name="pekerjaan" class="form-control">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Kewarganegaraan</label>
          <input type="text" name="kewarganegaraan" class="form-control">
        </div>

        <div class="d-flex justify-content-between mt-4">
          <button type="submit" name="simpan" class="btn btn-primary px-4">Simpan</button>
          <a href="data_warga.php" class="btn btn-secondary px-4">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
