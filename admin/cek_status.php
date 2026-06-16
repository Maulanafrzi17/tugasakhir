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

// 1. PROSES TAMBAH WARGA BARU
if (isset($_POST['btn_tambah'])) {
    $nik               = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $nama              = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jenis_kelamin     = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir      = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir     = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $alamat            = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $pekerjaan         = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
    $status_perkawinan = mysqli_real_escape_string($koneksi, $_POST['status_perkawinan']);
    $kewarganegaraan   = 'Indonesia'; 

    $query_add = "INSERT INTO warga (nik, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, pekerjaan, status_perkawinan, kewarganegaraan) 
                  VALUES ('$nik', '$nama', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$pekerjaan', '$status_perkawinan', '$kewarganegaraan')";
    
    if (mysqli_query($koneksi, $query_add)) {
        echo "<script>alert('Data warga baru berhasil ditambahkan!'); window.location='cek_status.php';</script>";
        exit();
    }
}

// 2. PROSES EDIT / UPDATE DATA WARGA
if (isset($_POST['btn_edit'])) {
    $id                = mysqli_real_escape_string($koneksi, $_POST['id_warga']);
    $nik               = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $nama              = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jenis_kelamin     = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir      = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir     = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $alamat            = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $pekerjaan         = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
    $status_perkawinan = mysqli_real_escape_string($koneksi, $_POST['status_perkawinan']);

    $query_update = "UPDATE warga SET 
                        nik='$nik', 
                        nama='$nama', 
                        jenis_kelamin='$jenis_kelamin', 
                        tempat_lahir='$tempat_lahir', 
                        tanggal_lahir='$tanggal_lahir', 
                        alamat='$alamat', 
                        pekerjaan='$pekerjaan', 
                        status_perkawinan='$status_perkawinan' 
                     WHERE id='$id'";
    
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Data kependudukan warga berhasil diperbarui!'); window.location='cek_status.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kelola Data Warga</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f4f7f6; }
        .sidebar-admin { background: linear-gradient(180deg, #114b3e 0%, #1a5f7a 100%); min-height: 100vh; color: white; padding-top: 25px; }
        .sidebar-link { color: rgba(255,255,255,0.75); text-decoration: none; display: block; padding: 12px 20px; font-weight: 600; }
        .sidebar-link:hover, .sidebar-link.active { color: white; background: rgba(255,255,255,0.1); border-left: 4px solid #f5af19; text-decoration: none; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR NAV (HANYA 2 MENU UTAMA) -->
        <div class="col-md-3 col-lg-2 sidebar-admin px-0 d-none d-md-block">
            <div class="text-center mb-4 px-3">
                <img src="/DESA/assets/img/logo.png" width="55" height="55" class="mb-2" alt="Logo" style="object-fit: contain;">
                <h6 class="font-weight-bold text-uppercase mb-0" style="font-size: 14px; letter-spacing: 0.5px;">Panel Kelurahan</h6>
                <small class="text-warning font-weight-bold">Admin Sistem</small>
            </div>
            <hr class="border-light opacity-25">
            <a href="cek_status.php" class="sidebar-link active"><i class="fas fa-users mr-2"></i> Daftar Status Warga</a>
            <a href="laporan_masyarakat.php" class="sidebar-link"><i class="fas fa-paste mr-2"></i> Laporan Masyarakat</a>
            <hr class="border-light opacity-25">
            <a href="logout.php" class="sidebar-link text-danger"><i class="fas fa-sign-out-alt mr-2"></i> Keluar</a>
        </div>

        <!-- AREA UTAMA KONTEN KEPENDUKUKAN -->
        <div class="col-md-9 col-lg-10 p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-weight-bold text-dark mb-0">Daftar Status Data Warga asli</h2>
                    <p class="text-muted small mb-0">Kelola master data kependudukan (Tambah, Edit, dan Sinkronisasi Status).</p>
                </div>
                <button class="btn btn-success font-weight-bold shadow-sm px-4" data-toggle="modal" data-target="#modalTambahWarga" style="border-radius: 8px;">
                    <i class="fas fa-user-plus mr-2"></i>Tambah Warga Baru
                </button>
            </div>

            <!-- TABEL MASTER DATA -->
            <div class="card card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped border-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama Lengkap</th>
                                <th>Jenis Kelamin</th>
                                <th>Tempat, Tgl Lahir</th>
                                <th>Alamat Rumah</th>
                                <th>Pekerjaan</th>
                                <th>Status Perkawinan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query_warga = mysqli_query($koneksi, "SELECT * FROM warga ORDER BY id ASC");
                            while ($row = mysqli_fetch_assoc($query_warga)) {
                            ?>
                                <tr>
                                    <td class="font-weight-bold"><?= $no++; ?></td>
                                    <td><span class="badge badge-secondary p-2" style="font-size:13px;"><i class="fas fa-id-card mr-1"></i> <?= $row['nik']; ?></span></td>
                                    <td class="font-weight-bold text-dark text-uppercase"><?= $row['nama']; ?></td>
                                    <td><?= $row['jenis_kelamin']; ?></td>
                                    <td class="small"><?= $row['tempat_lahir']; ?>, <?= $row['tanggal_lahir']; ?></td>
                                    <td class="small text-muted"><?= $row['alamat']; ?></td>
                                    <td class="small font-weight-bold text-secondary"><?= empty($row['pekerjaan']) || $row['pekerjaan'] == '-' ? 'Belum Bekerja' : $row['pekerjaan']; ?></td>
                                    <td>
                                        <span class="badge p-2 <?= (strtolower($row['status_perkawinan']) == 'sudah') ? 'badge-success' : 'badge-warning'; ?>" style="border-radius: 30px; font-size:11px; font-weight:bold; padding: 5px 12px !important;">
                                            <?= (strtolower($row['status_perkawinan']) == 'sudah') ? 'Sudah Kawin' : 'Belum Kawin'; ?>
                                        </span>
                                    </td>
                                    <td align="center">
                                        <button class="btn btn-sm btn-primary font-weight-bold px-3 btn-edit-trigger" 
                                                data-toggle="modal" 
                                                data-target="#modalEditWarga"
                                                data-id="<?= $row['id']; ?>"
                                                data-nik="<?= $row['nik']; ?>"
                                                data-nama="<?= $row['nama']; ?>"
                                                data-jk="<?= $row['jenis_kelamin']; ?>"
                                                data-tempat="<?= $row['tempat_lahir']; ?>"
                                                data-tgl="<?= $row['tanggal_lahir']; ?>"
                                                data-alamat="<?= $row['alamat']; ?>"
                                                data-kerja="<?= $row['pekerjaan']; ?>"
                                                data-status="<?= $row['status_perkawinan']; ?>"
                                                style="border-radius: 6px;">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: TAMBAH WARGA -->
<div class="modal fade" id="modalTambahWarga" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-user-plus mr-2"></i>Form Registrasi Warga Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="form-group">
                        <label class="font-weight-bold small">Nomor Induk Kependudukan (NIK):</label>
                        <input type="text" name="nik" class="form-control" maxlength="16" placeholder="Masukkan 16 digit NIK" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Nama Lengkap Warga:</label>
                        <input type="text" name="nama" class="form-control" placeholder="Ketik nama lengkap sesuai KTP" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Jenis Kelamin:</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold small">Tempat Lahir:</label>
                            <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota/Kabupaten" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold small">Tanggal Lahir:</label>
                            <input type="date" name="tanggal_lahir" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Alamat Rumah Tinggal:</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Nama Dusun / RT / RW" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold small">Pekerjaan:</label>
                            <input type="text" name="pekerjaan" class="form-control" placeholder="Contoh: Mahasiswa / PNS" value="-">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold small">Status Perkawinan:</label>
                            <select name="status_perkawinan" class="form-control" required>
                                <option value="belum">Belum Kawin</option>
                                <option value="sudah">Sudah Kawin</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" name="btn_tambah" class="btn btn-success font-weight-bold px-4">Simpan Warga</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: EDIT DATA WARGA -->
<div class="modal fade" id="modalEditWarga" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i>Modifikasi Data Kependudukan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_warga" id="edit_id">
                    <div class="form-group">
                        <label class="font-weight-bold small">Nomor Induk Kependudukan (NIK):</label>
                        <input type="text" name="nik" id="edit_nik" class="form-control" maxlength="16" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Nama Lengkap Warga:</label>
                        <input type="text" name="nama" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Jenis Kelamin:</label>
                        <select name="jenis_kelamin" id="edit_jk" class="form-control" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold small">Tempat Lahir:</label>
                            <input type="text" name="tempat_lahir" id="edit_tempat" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold small">Tanggal Lahir:</label>
                            <input type="date" name="tanggal_lahir" id="edit_tgl" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small">Alamat Rumah Tinggal:</label>
                        <textarea name="alamat" id="edit_alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold small">Pekerjaan:</label>
                            <input type="text" name="pekerjaan" id="edit_kerja" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold small">Status Perkawinan:</label>
                            <select name="status_perkawinan" id="edit_status" class="form-control" required>
                                <option value="belum">Belum Kawin</option>
                                <option value="sudah">Sudah Kawin</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" name="btn_edit" class="btn btn-primary font-weight-bold px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).on("click", ".btn-edit-trigger", function () {
    $("#edit_id").val($(this).data('id'));
    $("#edit_nik").val($(this).data('nik'));
    $("#edit_nama").val($(this).data('nama'));
    $("#edit_jk").val($(this).data('jk'));
    $("#edit_tempat").val($(this).data('tempat'));
    $("#edit_tgl").val($(this).data('tgl'));
    $("#edit_alamat").val($(this).data('alamat'));
    $("#edit_kerja").val($(this).data('kerja'));
    $("#edit_status").val($(this).data('status').toString().toLowerCase().trim());
});
</script>
</body>
</html>