<?php
session_start();

// Proteksi halaman admin
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: /DESA/admin/login.php");
    exit();
}

// Menghubungkan ke database Anda
if (file_exists("../config/koneksi.php")) { include "../config/koneksi.php"; } 
elseif (file_exists("config.php")) { include "config.php"; }

if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
}

// Deteksi Otomatis Nama Tabel Pengaduan Anda
$nama_tabel_aduan = "tb_pengaduan"; 
$check_table = mysqli_query($koneksi, "SHOW TABLES LIKE 'responsi'");
if (mysqli_num_rows($check_table) > 0) {
    $nama_tabel_aduan = "responsi"; 
}

// Proses Update Tindakan / Status Aduan oleh Admin
if (isset($_POST['update_status'])) {
    $id_pengaduan = mysqli_real_escape_string($koneksi, $_POST['id_pengaduan']);
    $status_baru  = mysqli_real_escape_string($koneksi, $_POST['status']);
    
    $kolom_id = ($nama_tabel_aduan == "responsi") ? "id" : "id_pengaduan";
    
    $query_update = "UPDATE $nama_tabel_aduan SET status='$status_baru' WHERE $kolom_id='$id_pengaduan'";
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Status aduan masyarakat berhasil diperbarui!'); window.location='data_pengaduan.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Data Pengaduan Masyarakat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f4f7f6; }
        .sidebar-admin {
            background: linear-gradient(180deg, #114b3e 0%, #1a5f7a 100%);
            min-height: 100vh; color: white; padding-top: 25px;
        }
        .sidebar-link { color: rgba(255,255,255,0.75); text-decoration: none; display: block; padding: 12px 20px; font-weight: 600; }
        .sidebar-link:hover, .sidebar-link.active { color: white; background: rgba(255,255,255,0.1); border-left: 4px solid #f5af19; text-decoration: none; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .badge-pending { background-color: #ffeeba; color: #9c6c16; }
        .badge-proses { background-color: #b8daff; color: #004085; }
        .badge-selesai { background-color: #c3e6cb; color: #155724; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- NAVIGATION SIDEBAR ADMIN -->
        <div class="col-md-3 col-lg-2 sidebar-admin px-0 d-none d-md-block">
            <div class="text-center mb-4 px-3">
                <!-- PERBAIKAN LOGO: Ditambahkan style object-fit contain & pembatasan tinggi proporsional -->
                <img src="/DESA/assets/img/logo.png" width="55" height="55" class="mb-2" alt="Logo" style="object-fit: contain;">
                <h6 class="font-weight-bold text-uppercase mb-0" style="font-size: 14px; letter-spacing: 0.5px;">Panel Kelurahan</h6>
                <small class="text-warning font-weight-bold">Admin Sistem</small>
            </div>
            <hr class="border-light opacity-25">
            <a href="dashboard.php" class="sidebar-link"><i class="fas fa-tachometer-alt mr-2"></i> Dashboard</a>
            <a href="data_surat.php" class="sidebar-link"><i class="fas fa-envelope-open-text mr-2"></i> Data Surat Masuk</a>
            <a href="data_pengaduan.php" class="sidebar-link active"><i class="fas fa-bullhorn mr-2"></i> Pengaduan Warga</a>
            <hr class="border-light opacity-25">
            <a href="logout.php" class="sidebar-link text-danger"><i class="fas fa-sign-out-alt mr-2"></i> Keluar (Logout)</a>
        </div>

        <!-- AREA UTAMA DATA KONTEN -->
        <div class="col-md-9 col-lg-10 p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-weight-bold text-dark mb-0">Pengaduan Keluhan Warga</h2>
                    <p class="text-muted small mb-0">Kelola dan tindak lanjuti setiap aspirasi serta laporan masalah dari masyarakat.</p>
                </div>
                <a href="/DESA/index.php" target="_blank" class="btn btn-outline-success font-weight-bold" style="border-radius: 8px;"><i class="fas fa-external-link-alt mr-2"></i> Lihat Website</a>
            </div>

            <!-- TABLE CARD -->
            <div class="card card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped border-0">
                        <thead class="thead-dark">
                            <tr>
                                <th style="border-radius: 8px 0 0 0;">No</th>
                                <th>Identitas Pelapor (NIK/Paspor)</th>
                                <th>Nama Lengkap</th>
                                <th>Judul Aduan</th>
                                <th>Isi Masalah / Keluhan</th>
                                <th>Status</th>
                                <th style="border-radius: 0 8px 0 0; text-align: center;">Tindakan Pamong</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query_aduan = mysqli_query($koneksi, "SELECT * FROM $nama_tabel_aduan ORDER BY 1 DESC");
                            
                            if ($query_aduan && mysqli_num_rows($query_aduan) > 0) {
                                while ($row = mysqli_fetch_assoc($query_aduan)) {
                                    $badge_class = "badge-pending";
                                    if ($row['status'] == "Proses") { $badge_class = "badge-proses"; }
                                    elseif ($row['status'] == "Selesai") { $badge_class = "badge-selesai"; }
                                    
                                    $id_kirim = isset($row['id_pengaduan']) ? $row['id_pengaduan'] : $row['id'];
                                    $v_nik    = isset($row['nik_paspor']) ? $row['nik_paspor'] : (isset($row['nik']) ? $row['nik'] : '-');
                                    $v_judul  = isset($row['judul_pengaduan']) ? $row['judul_pengaduan'] : (isset($row['judul']) ? $row['judul'] : 'Laporan Keluhan');
                                    $v_isi    = isset($row['isi_pengaduan']) ? $row['isi_pengaduan'] : (isset($row['isi']) ? $row['isi'] : '-');
                            ?>
                                <tr>
                                    <td class="font-weight-bold"><?= $no++; ?></td>
                                    <td><span class="badge badge-secondary p-2"><i class="fas fa-id-card mr-1"></i> <?= $v_nik; ?></span></td>
                                    <td class="font-weight-bold text-dark"><?= $row['nama']; ?></td>
                                    <td><u><?= $v_judul; ?></u></td>
                                    <td class="small text-muted" style="max-width: 250px;"><?= $v_isi; ?></td>
                                    <td><span class="badge <?= $badge_class; ?> p-2 px-3 font-weight-bold" style="border-radius: 30px行业;"><?= $row['status']; ?></span></td>
                                    <td align="center">
                                        <form action="" method="POST" class="form-inline justify-content-center">
                                            <input type="hidden" name="id_pengaduan" value="<?= $id_kirim; ?>">
                                            <select name="status" class="form-control form-control-sm mr-2" required style="border-radius: 6px;">
                                                <option value="Pending" <?= ($row['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                <option value="Proses" <?= ($row['status'] == 'Proses') ? 'selected' : ''; ?>>Proses</option>
                                                <option value="Selesai" <?= ($row['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-sm btn-primary font-weight-bold px-3" style="border-radius: 6px;"><i class="fas fa-save"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center text-muted font-weight-bold p-4'>Belum ada laporan pengaduan masyarakat yang tersimpan di database server.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>