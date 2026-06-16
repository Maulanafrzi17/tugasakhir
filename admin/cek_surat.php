<?php
session_start();

// Menghubungkan ke konfigurasi database Anda
if (file_exists("../config/koneksi.php")) { 
    include "../config/koneksi.php"; 
} elseif (file_exists("config/koneksi.php")) { 
    include "config/koneksi.php"; 
}

if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
}

// Include PDF Generator Engine
require_once(__DIR__ . '/generate_surat.php');

// ==================== LOGIKA UPDATE STATUS SURAT ====================
if (isset($_POST['update_status'])) {
    $id_pengajuan = $_POST['id_pengajuan'];
    $status_baru  = $_POST['status'];

    $update = mysqli_query($koneksi, "UPDATE tb_pengajuan SET status='$status_baru' WHERE id_pengajuan='$id_pengajuan'");
    if ($update) {
        // AUTO-GENERATE PDF ketika status diubah ke "Selesai"
        if ($status_baru == 'Selesai') {
            $hasil_pdf = generateSuratPDF($id_pengajuan, $koneksi);
            if ($hasil_pdf) {
                echo "<script>alert('Status berhasil diperbarui ke Selesai!\nSurat PDF telah digenerate otomatis: " . $hasil_pdf . "'); window.location='cek_surat.php';</script>";
            } else {
                echo "<script>alert('Status diperbarui, namun gagal generate PDF. Pastikan data warga tersedia.'); window.location='cek_surat.php';</script>";
            }
        } else {
            echo "<script>alert('Status pengajuan surat berhasil diperbarui!'); window.location='cek_surat.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal memperbarui status: " . mysqli_error($koneksi) . "');</script>";
    }
}

// ==================== LOGIKA HAPUS PENGAJUAN ====================
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $hapus = mysqli_query($koneksi, "DELETE FROM tb_pengajuan WHERE id_pengajuan='$id_hapus'");
    if ($hapus) {
        echo "<script>alert('Data pengajuan surat berhasil dihapus!'); window.location='cek_surat.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengajuan Surat - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f4f6f9; }
        .main-header {
            background: linear-gradient(135deg, #114b3e 0%, #1a5f7a 100%);
            color: white; padding: 12px 30px; border-bottom: 3px solid #f5af19;
        }
        .wrapper { display: flex; align-items: stretch; }
        .sidebar {
            min-width: 270px; max-width: 270px; background: #2c3e50;
            color: #fff; min-height: calc(100vh - 65px);
        }
        .sidebar .sidebar-header { padding: 20px; background: #1a252f; text-align: center; }
        .sidebar ul li a { padding: 14px 20px; font-size: 15px; display: block; color: #cbd5e0; text-decoration: none; }
        .sidebar ul li a:hover, .sidebar ul li.active > a { color: #fff; background: #34495e; border-left: 5px solid #f5af19; }
        .content-container { width: 100%; padding: 30px; }
        .card-custom { background: white; border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .table th { background-color: #f8f9fa; color: #333; }
    </style>
</head>
<body>

    <!-- TOP NAVBAR -->
    <nav class="main-header d-flex justify-content-between align-items-center shadow-sm">
        <div class="d-flex align-items-center">
            <img src="../assets/img/logo.png" width="45" height="45" class="mr-3 rounded" style="object-fit: contain;" onerror="this.src='https://via.placeholder.com/45/114b3e/ffffff?text=LOGO'">
            <h4 class="mb-0 font-weight-bold text-uppercase" style="letter-spacing: 1px; font-size: 20px;">Panel Administrasi Desa</h4>
        </div>
        <a href="logout.php" class="btn btn-danger font-weight-bold px-4" style="border-radius: 8px;"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
    </nav>

    <div class="wrapper">
        <!-- SIDEBAR NAVIGATION -->
        <nav class="sidebar shadow">
            <div class="sidebar-header">
                <i class="fas fa-user-shield fa-3x text-light mb-2"></i>
                <h6 class="mb-0 font-weight-bold text-uppercase"><?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'ADMIN'; ?></h6>
                <small class="text-success"><i class="fas fa-circle mr-1" style="font-size: 10px;"></i> Petugas Aktif</small>
            </div>
            <ul class="list-unstyled components">
                <li>
                    <a href="dashboard.php"><i class="fas fa-home fa-fw mr-3"></i> Beranda Utama</a>
                </li>
                <li class="active">
                    <a href="cek_surat.php"><i class="fas fa-file-invoice fa-fw mr-3"></i> Daftar Pengajuan Surat</a>
                </li>
                <li>
                    <a href="data_pengaduan.php"><i class="fas fa-bullhorn fa-fw mr-3"></i> Aduan Masyarakat</a>
                </li>
                <li>
                    <a href="cek_status.php"><i class="fas fa-users fa-fw mr-3"></i> Daftar Status Warga</a>
                </li>
                <li>
                    <a href="../index.php" target="_blank"><i class="fas fa-globe fa-fw mr-3"></i> Lihat Website Depan</a>
                </li>
            </ul>
        </nav>

        <!-- AREA TABEL DATA -->
        <div class="content-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-weight-bold text-dark mb-0">Daftar Pengajuan Surat Warga</h2>
                    <p class="text-muted mb-0">Kelola dokumen permohonan surat mandiri dari warga asli maupun asing.</p>
                </div>
            </div>

            <div class="card card-custom p-4 shadow-sm">
                <!-- Fitur Cari Data -->
                <form action="" method="GET" class="mb-4">
                    <div class="input-group" style="max-width: 400px;">
                        <input type="text" name="cari" class="form-control" placeholder="Cari berdasarkan NIK atau Nama..." value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover vertical-align-middle">
                        <thead class="text-center">
                            <tr>
                                <th width="4%">No</th>
                                <th width="6%">Warga</th>
                                <th width="12%">NIK / Paspor</th>
                                <th width="14%">Nama Lengkap</th>
                                <th width="16%">Jenis Surat</th>
                                <th width="10%">Status</th>
                                <th width="12%">Surat Jadi</th>
                                <th width="26%">Aksi Pengubahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $where_clause = "";
                            
                            // Jika sedang mencari data
                            if (isset($_GET['cari']) && $_GET['cari'] != '') {
                                $s = mysqli_real_escape_string($koneksi, $_GET['cari']);
                                $where_clause = " WHERE nik_paspor LIKE '%$s%' OR nama LIKE '%$s%' ";
                            }

                            $query_string = "SELECT * FROM tb_pengajuan" . $where_clause . " ORDER BY id_pengajuan DESC";
                            $result = mysqli_query($koneksi, $query_string);

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_array($result)) {
                                    // Variasi warna badge status
                                    $badge_class = "badge-warning"; // Pending
                                    if ($row['status'] == 'Proses') { $badge_class = "badge-info"; }
                                    elseif ($row['status'] == 'Selesai') { $badge_class = "badge-success"; }
                                    
                                    // Variasi warga
                                    $warga_badge = ($row['kewarganegaraan'] == 'WNI') ? 'badge-primary' : 'badge-dark';
                                    ?>
                                    <tr>
                                        <td class="text-center font-weight-bold"><?php echo $no++; ?></td>
                                        <td class="text-center"><span class="badge <?php echo $warga_badge; ?> p-1"><?php echo $row['kewarganegaraan']; ?></span></td>
                                        <td><code><?php echo $row['nik_paspor']; ?></code></td>
                                        <td><strong><?php echo $row['nama']; ?></strong></td>
                                        <td><i class="fas fa-file-alt text-muted mr-2"></i><?php echo $row['jenis_surat']; ?></td>
                                        <td class="text-center">
                                            <span class="badge <?php echo $badge_class; ?> p-2 px-3 shadow-sm" style="border-radius: 20px;">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($row['file_surat_jadi'])): ?>
                                                <a href="generate_surat.php?download=1&id=<?php echo $row['id_pengajuan']; ?>" target="_blank" class="btn btn-sm btn-success font-weight-bold" title="Unduh PDF Surat">
                                                    <i class="fas fa-file-pdf mr-1"></i> PDF
                                                </a>
                                            <?php elseif ($row['status'] == 'Selesai'): ?>
                                                <span class="badge badge-warning p-1">Gagal Generate</span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <!-- Form Aksi Update Status -->
                                            <form action="" method="POST" class="form-inline d-flex justify-content-between">
                                                <input type="hidden" name="id_pengajuan" value="<?php echo $row['id_pengajuan']; ?>">
                                                <select name="status" class="form-control form-control-sm mr-2" style="width: 110px;">
                                                    <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                                    <option value="Proses" <?php if($row['status']=='Proses') echo 'selected'; ?>>Proses</option>
                                                    <option value="Selesai" <?php if($row['status']=='Selesai') echo 'selected'; ?>>Selesai</option>
                                                </select>
                                                <button type="submit" name="update_status" class="btn btn-sm btn-dark font-weight-bold mr-1"><i class="fas fa-save"></i></button>
                                                <a href="cek_surat.php?hapus=<?php echo $row['id_pengajuan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengajuan ini?');" title="Hapus"><i class="fas fa-trash"></i></a>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center text-muted font-italic py-4'>Belum ada data permohonan surat masuk.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>