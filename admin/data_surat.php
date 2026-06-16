<?php
session_start();

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: /DESA/admin/login.php");
    exit();
}

if (file_exists("../config/koneksi.php")) { include "../config/koneksi.php"; } 
elseif (file_exists("config.php")) { include "config.php"; }

if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
}

// Include PDF Generator Engine
require_once(__DIR__ . '/generate_surat.php');

if (isset($_POST['update_surat'])) {
    $id_pengajuan = mysqli_real_escape_string($koneksi, $_POST['id_pengajuan']);
    $status_baru   = mysqli_real_escape_string($koneksi, $_POST['status']);
    
    $query_update = "UPDATE tb_pengajuan SET status='$status_baru' WHERE id_pengajuan='$id_pengajuan'";
    if (mysqli_query($koneksi, $query_update)) {
        if ($status_baru == 'Selesai') {
            $hasil_pdf = generateSuratPDF($id_pengajuan, $koneksi);
            if ($hasil_pdf) {
                echo "<script>alert('Status berhasil diperbarui ke Selesai!\\nSurat PDF telah digenerate otomatis: " . $hasil_pdf . "'); window.location='data_surat.php';</script>";
                exit();
            } else {
                echo "<script>alert('Status diperbarui, namun gagal generate PDF. Pastikan data warga tersedia.'); window.location='data_surat.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Status berkas surat berhasil diperbarui!'); window.location='data_surat.php';</script>";
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data Surat Masuk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f4f7f6; }
        .sidebar-admin { background: linear-gradient(180deg, #114b3e 0%, #1a5f7a 100%); min-height: 100vh; color: white; padding-top: 20px; }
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
        <div class="col-md-3 col-lg-2 sidebar-admin px-0">
            <div class="text-center mb-4 px-3">
                <img src="/DESA/assets/img/logo.png" width="60" height="60" class="mb-2" alt="Logo" style="object-fit: contain;">
                <h6 class="font-weight-bold text-uppercase mb-0">Panel Kelurahan</h6>
                <small class="text-warning">Admin Sistem</small>
            </div>
            <hr class="border-light opacity-25">
            <a href="dashboard.php" class="sidebar-link"><i class="fas fa-tachometer-alt mr-2"></i> Dashboard</a>
            <a href="cek_status.php" class="sidebar-link"><i class="fas fa-users mr-2"></i> Daftar Status Warga</a>
            <a href="data_surat.php" class="sidebar-link active"><i class="fas fa-envelope-open-text mr-2"></i> Data Surat Masuk</a>
            <a href="data_pengaduan.php" class="sidebar-link"><i class="fas fa-bullhorn mr-2"></i> Pengaduan Warga</a>
            <hr class="border-light opacity-25">
            <a href="logout.php" class="sidebar-link text-danger"><i class="fas fa-sign-out-alt mr-2"></i> Keluar</a>
        </div>

        <div class="col-md-9 col-lg-10 p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-weight-bold text-dark mb-0">Permohonan Surat Mandiri Warga</h2>
                    <p class="text-muted small mb-0">Halaman khusus pengelolaan cetak berkas surat masuk dari fitur web utama.</p>
                </div>
            </div>

            <div class="card card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Kewarganegaraan</th>
                                <th>NIK / Paspor</th>
                                <th>Nama Pemohon</th>
                                <th>Jenis Surat</th>
                                <th>Keperluan</th>
                                <th>Status Berkas</th>
                                <th class="text-center">Surat Jadi</th>
                                <th class="text-center">Tindakan Pamong</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query_surat = mysqli_query($koneksi, "SELECT * FROM tb_pengajuan ORDER BY id_pengajuan DESC");
                            if ($query_surat && mysqli_num_rows($query_surat) > 0) {
                                while ($row = mysqli_fetch_assoc($query_surat)) {
                                    $b_class = "badge-pending";
                                    if ($row['status'] == "Proses") { $b_class = "badge-proses"; }
                                    elseif ($row['status'] == "Selesai") { $b_class = "badge-selesai"; }
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><span class="badge badge-info"><?= $row['kewarganegaraan']; ?></span></td>
                                    <td><span class="badge badge-secondary"><?= $row['nik_paspor']; ?></span></td>
                                    <td class="font-weight-bold text-dark"><?= $row['nama']; ?></td>
                                    <td class="text-primary font-weight-bold"><?= $row['jenis_surat']; ?></td>
                                    <td class="small text-muted"><?= $row['keterangan']; ?></td>
                                    <td><span class="badge <?= $b_class; ?> p-2" style="border-radius:30px;"><?= $row['status']; ?></span></td>
                                    <td align="center">
                                        <?php if (!empty($row['file_surat_jadi'])): ?>
                                            <a href="generate_surat.php?download=1&id=<?= $row['id_pengajuan']; ?>" target="_blank" class="btn btn-sm btn-success font-weight-bold" title="Unduh PDF Surat">
                                                <i class="fas fa-file-pdf mr-1"></i> PDF
                                            </a>
                                        <?php elseif ($row['status'] == 'Selesai'): ?>
                                            <span class="badge badge-warning p-1">Gagal Generate</span>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td align="center">
                                        <form action="" method="POST" class="form-inline justify-content-center">
                                            <input type="hidden" name="id_pengajuan" value="<?= $row['id_pengajuan']; ?>">
                                            <select name="status" class="form-control form-control-sm mr-2">
                                                <option value="Pending" <?= ($row['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                <option value="Proses" <?= ($row['status'] == 'Proses') ? 'selected' : ''; ?>>Proses</option>
                                                <option value="Selesai" <?= ($row['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                            </select>
                                            <button type="submit" name="update_surat" class="btn btn-sm btn-primary"><i class="fas fa-save"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center text-muted p-4'>Belum ada warga yang mengajukan surat mandiri.</td></tr>";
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