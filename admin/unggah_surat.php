<?php
// 1. Hubungkan ke database proyek Anda
// Sesuaikan dengan variabel koneksi database yang Anda gunakan (misal: include '../koneksi.php';)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "nama_database_desa_anda"; // <-- GANTI DENGAN NAMA DATABASE ANDA

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$pesan = "";

// 2. Proses saat tombol "Unggah Surat" diklik
if (isset($_POST['submit'])) {
    $nomor_surat = mysqli_real_escape_string($koneksi, $_POST['nomor_surat']);
    $perihal     = mysqli_real_escape_string($koneksi, $_POST['perihal']);
    
    // Informasi berkas PDF yang diunggah
    $file_name = $_FILES['file_pdf']['name'];
    $file_tmp  = $_FILES['file_pdf']['tmp_name'];
    $file_size = $_FILES['file_pdf']['size'];
    $file_error = $_FILES['file_pdf']['error'];
    
    // Ambil ekstensi file
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Tentukan folder tujuan penyimpanan berkas PDF
    // Folder "uploads" akan dibuat otomatis jika belum ada di dalam folder admin
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    // Validasi input berkas
    if ($file_error === 4) {
        $pesan = "<div class='alert alert-danger'>Silakan pilih berkas PDF terlebih dahulu!</div>";
    } elseif ($file_ext !== 'pdf') {
        $pesan = "<div class='alert alert-danger'>Format salah! Hanya berkas berformat .PDF yang diperbolehkan.</div>";
    } elseif ($file_size > 5242880) { // Batasi maksimal file 5 MB (5 * 1024 * 1024 bytes)
        $pesan = "<div class='alert alert-danger'>Ukuran berkas terlalu besar! Maksimal berkas adalah 5 MB.</div>";
    } else {
        // Enkripsi/Ubah nama berkas agar unik dan menghindari karakter spasi yang merusak URL browser
        $new_file_name = "surat_" . time() . "_" . uniqid() . ".pdf";
        $target_file = $target_dir . $new_file_name;
        
        // Pindahkan berkas dari folder temporary lokal komputer ke folder proyek uploads/
        if (move_uploaded_file($file_tmp, $target_file)) {
            // Masukkan nama file terenkripsi tadi ke database
            $query = "INSERT INTO tb_surat (nomor_surat, perihal, file_pdf) VALUES ('$nomor_surat', '$perihal', '$new_file_name')";
            $simpan = mysqli_query($koneksi, $query);
            
            if ($simpan) {
                $pesan = "<div class='alert alert-success'>Berhasil! Surat resmi dan berkas PDF berhasil disimpan.</div>";
            } else {
                $pesan = "<div class='alert alert-danger'>Gagal menyimpan data surat ke database: " . mysqli_error($koneksi) . "</div>";
            }
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal mengunggah berkas fisik PDF ke server folder.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Unggah PDF Surat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white font-weight-bold">
                    Form Unggah PDF Surat Resmi Desa
                </div>
                <div class="card-body">
                    
                    <?php echo $pesan; ?>

                    <form action="" method="POST" enctype="multipart/form-data">
                        
                        <div class="form-group">
                            <label class="font-weight-bold">Nomor Surat</label>
                            <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 145/SK/Ds-Btl/2026" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Perihal / Keterangan Surat</label>
                            <input type="text" name="perihal" class="form-control" placeholder="Contoh: Surat Keterangan Domisili Warga" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Pilih Berkas File (Format .PDF)</label>
                            <input type="file" name="file_pdf" class="form-control-file" accept=".pdf" required>
                            <small class="text-muted">Pastikan format berkas berupa .pdf dengan ukuran maksimal 5 MB.</small>
                        </div>

                        <hr>
                        <button type="submit" name="submit" class="btn btn-success btn-block">
                            Simpan &amp; Unggah Berkas PDF
                        </button>
                    </form>
s
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>