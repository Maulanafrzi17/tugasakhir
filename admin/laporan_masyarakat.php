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

// Include PDF Generator Engine
require_once(__DIR__ . '/generate_surat.php');

// PROSES 1: Update Status Surat Masuk
if (isset($_POST['update_surat'])) {
    $id_pengajuan = mysqli_real_escape_string($koneksi, $_POST['id_pengajuan']);
    $status_baru   = mysqli_real_escape_string($koneksi, $_POST['status']);
    
    $query_update = "UPDATE tb_pengajuan SET status='$status_baru' WHERE id_pengajuan='$id_pengajuan'";
    if (mysqli_query($koneksi, $query_update)) {
        if ($status_baru == 'Selesai') {
            $hasil_pdf = generateSuratPDF($id_pengajuan, $koneksi);
            if ($hasil_pdf) {
                echo "<script>alert('Status berhasil diperbarui ke Selesai!\\nSurat PDF telah digenerate otomatis: " . $hasil_pdf . "'); window.location='laporan_masyarakat.php?tab=surat';</script>";
                exit();
            } else {
                echo "<script>alert('Status diperbarui, namun gagal generate PDF. Pastikan data warga tersedia.'); window.location='laporan_masyarakat.php?tab=surat';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Status berkas surat berhasil diperbarui!'); window.location='laporan_masyarakat.php?tab=surat';</script>";
            exit();
        }
    }
}

// PROSES 2: Update Status Aduan Masyarakat
if (isset($_POST['update_aduan'])) {
    $id_pengaduan = mysqli_real_escape_string($koneksi, $_POST['id_pengaduan']);
    $status_baru  = mysqli_real_escape_string($koneksi, $_POST['status']);
    
    $kolom_id = ($nama_tabel_aduan == "responsi") ? "id" : "id_pengaduan";
    
    $query_update = "UPDATE $nama_tabel_aduan SET status='$status_baru' WHERE $kolom_id='$id_pengaduan'";
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Status tindakan aduan berhasil diperbarui!'); window.location='laporan_masyarakat.php?tab=aduan';</script>";
        exit();
    }
}

$tab_aktif = isset($_GET['tab']) ? $_GET['tab'] : 'surat';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Laporan Masyarakat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f4f7f6; }
        .sidebar-admin { background: linear-gradient(180deg, #114b3e 0%, #1a5f7a 100%); min-height: 100vh; color: white; padding-top: 25px; }
        .sidebar-link { color: rgba(255,255,255,0.75); text-decoration: none; display: block; padding: 12px 20px; font-weight: 600; }
        .sidebar-link:hover, .sidebar-link.active { color: white; background: rgba(255,255,255,0.1); border-left: 4px solid #f5af19; text-decoration: none; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; }
        .nav-tabs-custom .nav-link { border: none; color: #6c757d; font-weight: bold; padding: 12px 25px; border-radius: 8px 8px 0 0; }
        .nav-tabs-custom .nav-link.active { background-color: #114b3e; color: white !important; }
        .badge-pending { background-color: #ffeeba; color: #9c6c16; }
        .badge-proses { background-color: #b8daff; color: #004085; }
        .badge-selesai { background-color: #c3e6cb; color: #155724; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR NAV (HANYA 2 MENU UTAMA) -->
        <div class="col-md-3 col-lg-2 sidebar-admin px-0 d-none d-md-block">
            <div class="text-center mb-4 px-3">
                <img src="/DESA/assets/img/logo.png" width="55" height="55" class="mb-2" alt="Logo" style="object-fit: contain;">
                <h6 class="font-weight-bold text-uppercase mb-0" style="font-size: 14px;">Panel Kelurahan</h6>
                <small class="text-warning font-weight-bold">Admin Sistem</small>
            </div>
            <hr class="border-light opacity-25">
            <a href="cek_status.php" class="sidebar-link"><i class="fas fa-users mr-2"></i> Daftar Status Warga</a>
            <a href="laporan_masyarakat.php" class="sidebar-link active"><i class="fas fa-paste mr-2"></i> Laporan Masyarakat</a>
            <hr class="border-light opacity-25">
            <a href="logout.php" class="sidebar-link text-danger"><i class="fas fa-sign-out-alt mr-2"></i> Keluar</a>
        </div>

        <!-- MAIN CONTENT AREA -->
        <div class="col-md-9 col-lg-10 p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-weight-bold text-dark mb-0">Pusat Laporan & Berkas Masyarakat</h2>
                    <p class="text-muted small mb-0">Satu ruang panel terpadu untuk memproses permohonan surat administrasi dan keluhan pengaduan warga.</p>
                </div>
                <a href="/DESA/index.php" target="_blank" class="btn btn-outline-success font-weight-bold" style="border-radius: 8px;"><i class="fas fa-external-link-alt mr-2"></i> Lihat Website</a>
            </div>

            <!-- TAB SYSTEM CONTROLLER -->
            <ul class="nav nav-tabs nav-tabs-custom border-bottom-0 mb-0" id="laporanTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link <?= ($tab_aktif == 'surat') ? 'active' : ''; ?>" id="surat-tab" data-toggle="tab" href="#surat-panel" role="tab"><i class="fas fa-envelope-open-text mr-2"></i>1. Daftar Pengajuan Surat Masuk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($tab_aktif == 'aduan') ? 'active' : ''; ?>" id="aduan-tab" data-toggle="tab" href="#aduan-panel" role="tab"><i class="fas fa-bullhorn mr-2"></i>2. Aduan & Keluhan Masyarakat</a>
                </li>
            </ul>

            <div class="card card-custom p-4" style="border-radius: 0 12px 12px 12px;">
                <div class="tab-content" id="laporanTabContent">
                    
                    <!-- TAB 1: DATA PENGAJUAN SURAT -->
                    <div class="tab-pane fade <?= ($tab_aktif == 'surat') ? 'show active' : ''; ?>" id="surat-panel" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped border-0">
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
                                    $no_s = 1;
                                    $q_surat = mysqli_query($koneksi, "SELECT * FROM tb_pengajuan ORDER BY id_pengajuan DESC");
                                    if ($q_surat && mysqli_num_rows($q_surat) > 0) {
                                        while ($r_s = mysqli_fetch_assoc($q_surat)) {
                                            $b_class = "badge-pending";
                                            if ($r_s['status'] == "Proses") { $b_class = "badge-proses"; }
                                            elseif ($r_s['status'] == "Selesai") { $b_class = "badge-selesai"; }
                                    ?>
                                        <tr>
                                            <td class="font-weight-bold"><?= $no_s++; ?></td>
                                            <td><span class="badge badge-info"><?= $r_s['kewarganegaraan']; ?></span></td>
                                            <td><span class="badge badge-secondary"><?= $r_s['nik_paspor']; ?></span></td>
                                            <td class="font-weight-bold text-dark"><?= $r_s['nama']; ?></td>
                                            <td class="text-primary font-weight-bold"><?= $r_s['jenis_surat']; ?></td>
                                            <td class="small text-muted"><?= $r_s['keterangan']; ?></td>
                                            <td><span class="badge <?= $b_class; ?> p-2" style="border-radius:30px;"><?= $r_s['status']; ?></span></td>
                                            <td align="center">
                                                <?php if (!empty($r_s['file_surat_jadi'])): ?>
                                                    <a href="generate_surat.php?download=1&id=<?= $r_s['id_pengajuan']; ?>" target="_blank" class="btn btn-sm btn-success font-weight-bold" title="Unduh PDF Surat">
                                                        <i class="fas fa-file-pdf mr-1"></i> PDF
                                                    </a>
                                                <?php elseif ($r_s['status'] == 'Selesai'): ?>
                                                    <span class="badge badge-warning p-1">Gagal Generate</span>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td align="center">
                                                <form action="" method="POST" class="form-inline justify-content-center">
                                                    <input type="hidden" name="id_pengajuan" value="<?= $r_s['id_pengajuan']; ?>">
                                                    <select name="status" class="form-control form-control-sm mr-2">
                                                        <option value="Pending" <?= ($r_s['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="Proses" <?= ($r_s['status'] == 'Proses') ? 'selected' : ''; ?>>Proses</option>
                                                        <option value="Selesai" <?= ($r_s['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                                    </select>
                                                    <button type="submit" name="update_surat" class="btn btn-sm btn-primary"><i class="fas fa-save"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php 
                                        }
                                    } else {
                                        echo "<tr><td colspan='8' class='text-center text-muted p-4'>Belum ada berkas pengajuan surat masuk.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: DATA ADUAN MASALAH -->
                    <div class="tab-pane fade <?= ($tab_aktif == 'aduan') ? 'show active' : ''; ?>" id="aduan-panel" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped border-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Identitas Pelapor</th>
                                        <th>Nama Lengkap</th>
                                        <th>Judul Aduan</th>
                                        <th>Isi Masalah / Keluhan</th>
                                        <th>Status Laporan</th>
                                        <th class="text-center">Tindakan Pamong</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no_a = 1;
                                    $q_aduan = mysqli_query($koneksi, "SELECT * FROM $nama_tabel_aduan ORDER BY 1 DESC");
                                    if ($q_aduan && mysqli_num_rows($q_aduan) > 0) {
                                        while ($r_a = mysqli_fetch_assoc($q_aduan)) {
                                            $b_class = "badge-pending";
                                            if ($r_a['status'] == "Proses") { $b_class = "badge-proses"; }
                                            elseif ($r_a['status'] == "Selesai") { $b_class = "badge-selesai"; }
                                            
                                            $id_kirim = isset($r_a['id_pengaduan']) ? $r_a['id_pengaduan'] : $r_a['id'];
                                            $v_nik    = isset($r_a['nik_paspor']) ? $r_a['nik_paspor'] : (isset($r_a['nik']) ? $r_a['nik'] : '-');
                                            $v_judul  = isset($r_a['judul_pengaduan']) ? $r_a['judul_pengaduan'] : (isset($r_a['judul']) ? $r_a['judul'] : 'Laporan Keluhan');
                                            $v_isi    = isset($r_a['isi_pengaduan']) ? $r_a['isi_pengaduan'] : (isset($r_a['isi']) ? $r_a['isi'] : '-');
                                    ?>
                                        <tr>
                                            <td class="font-weight-bold"><?= $no_a++; ?></td>
                                            <td><span class="badge badge-secondary p-2"><i class="fas fa-id-card mr-1"></i> <?= $v_nik; ?></span></td>
                                            <td class="font-weight-bold text-dark"><?= $r_a['nama']; ?></td>
                                            <td><u><?= $v_judul; ?></u></td>
                                            <td class="small text-muted" style="max-width: 250px;"><?= $v_isi; ?></td>
                                            <td><span class="badge <?= $b_class; ?> p-2 px-3 font-weight-bold" style="border-radius: 30px;"><?= $r_a['status']; ?></span></td>
                                            <td align="center">
                                                <form action="" method="POST" class="form-inline justify-content-center">
                                                    <input type="hidden" name="id_pengaduan" value="<?= $id_kirim; ?>">
                                                    <select name="status" class="form-control form-control-sm mr-2" required>
                                                        <option value="Pending" <?= ($r_a['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="Proses" <?= ($r_a['status'] == 'Proses') ? 'selected' : ''; ?>>Proses</option>
                                                        <option value="Selesai" <?= ($r_a['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                                    </select>
                                                    <button type="submit" name="update_aduan" class="btn btn-sm btn-primary"><i class="fas fa-save"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php 
                                        }
                                    } else {
                                        echo "<tr><td colspan='7' class='text-center text-muted p-4'>Belum ada laporan keluhan dari masyarakat.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>