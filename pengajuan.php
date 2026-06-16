<?php
include('config/koneksi.php');
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengajuan Surat | Desa Kebonagung</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f7fb;
    }
    nav.navbar {
      background-color: #002b5c;
    }
    .navbar-brand img {
      height: 45px;
    }
    .form-container {
      max-width: 700px;
      margin: 80px auto;
      background: white;
      padding: 25px 30px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .btn-primary {
      background-color: #003b80;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
     <img src="assets/img/logo.png" alt="Logo Desa" height="45">
      <span class="ms-2 fw-bold">DESA KEBONAGUNG</span>
    </a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
      
        <li class="nav-item"><a class="nav-link active" href="pengajuan.php">Pengajuan Surat</a></li>
      </ul>
      <a href="index.php" class="btn btn-light btn-sm ms-3">Beranda</a>
    </div>
  </div>
</nav>

<!-- Form Pengajuan -->
<div class="container form-container">
  <h3 class="text-center text-primary mb-4">Form Pengajuan Surat</h3>

  <form method="POST" action="proses_pengajuan.php">
    <div class="mb-3">
      <label for="nik" class="form-label">Nomor Induk Kependudukan (NIK)</label>
      <input type="text" name="nik" class="form-control" placeholder="Contoh: 3510xxxxxxxx" required>
    </div>

    <div class="mb-3">
      <label for="jenis_surat" class="form-label">Pilih Jenis Surat</label>
      <select name="jenis_surat" class="form-select" required>
        <option value="">-- Pilih Surat --</option>
        <?php
        $query_surat = mysqli_query($conn, "SELECT * FROM jenis_surat ORDER BY nama_surat ASC");
        if (mysqli_num_rows($query_surat) > 0) {
            while ($row = mysqli_fetch_assoc($query_surat)) {
                echo "<option value='{$row['nama_surat']}'>{$row['nama_surat']}</option>";
            }
        } else {
            echo "<option value=''>Tidak ada jenis surat tersedia</option>";
        }
        ?>
      </select>
    </div>

    <div class="text-center">
      <button type="submit" class="btn btn-primary px-4">Kirim Pengajuan</button>
    </div>
  </form>
</div>

</body>
</html>
