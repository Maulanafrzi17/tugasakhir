<?php
session_start();
// Menghubungkan ke file konfigurasi database Anda
include "admin/config.php"; 

if (isset($_POST['kirim_pengaduan'])) {
    $kewarganegaraan = $_POST['kewarganegaraan'];
    $nik_paspor      = ($kewarganegaraan == 'WNA') ? $_POST['no_paspor'] : $_POST['nik'];
    $nama            = $_POST['nama'];
    $judul_pengaduan = $_POST['judul_pengaduan'];
    $isi_pengaduan   = $_POST['isi_pengaduan'];
    $status          = "Pending";

    // Proses Upload Foto Bukti Pengaduan
    $nama_foto       = $_FILES['foto_bukti']['name'];
    $source          = $_FILES['foto_bukti']['tmp_name'];
    $folder          = "assets/img/pengaduan/"; // Pastikan folder ini sudah dibuat

    // Buat folder otomatis jika belum ada
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if ($nama_foto != "") {
        // Mengurangi risiko nama file kembar dengan menambahkan timestamp
        $foto_baru = time() . "_" . $nama_foto;
        move_uploaded_file($source, $folder . $foto_baru);

        // Simpan ke database
        $query = "INSERT INTO tb_pengaduan (kewarganegaraan, nik_paspor, nama, judul_pengaduan, isi_pengaduan, foto_bukti, status) 
                  VALUES ('$kewarganegaraan', '$nik_paspor', '$nama', '$judul_pengaduan', '$isi_pengaduan', '$foto_baru', '$status')";
        
        $simpan = mysqli_query($koneksi, $query);

        if ($simpan) {
            echo "<script>
                    alert('Pengaduan Anda berhasil dikirim dan akan segera diproses!');
                    window.location='index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal mengirimkan laporan. Silakan coba lagi.');
                    window.location='page_pengaduan.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Wajib melampirkan foto bukti laporan!');
                window.location='page_pengaduan.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan Masyarakat - Desa Kebonagung</title>
    <!-- Tambahkan framework CSS Anda di sini, contoh menggunakan CDN Bootstrap jika diperlukan -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <script>
        function proteksiIdentitas() {
            var status = document.getElementById("kewarganegaraan").value;
            var kolomNik = document.getElementById("kolom_nik");
            var kolomPaspor = document.getElementById("kolom_paspor");

            if (status === "WNA") {
                kolomNik.style.display = "none";
                kolomPaspor.style.display = "block";
                document.getElementById("input_nik").removeAttribute("required");
                document.getElementById("input_paspor").setAttribute("required", "required");
            } else {
                kolomNik.style.display = "block";
                kolomPaspor.style.display = "none";
                document.getElementById("input_paspor").removeAttribute("required");
                document.getElementById("input_nik").setAttribute("required", "required");
            }
        }
    </script>
</head>
<body class="bg-light">

    <div class="container my-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4>Form Layanan Pengaduan Masyarakat</h4>
                <p class="mb-0">Sampaikan laporan Anda secara langsung kepada pemerintah Desa Kebonagung</p>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Pilihan Kewarganegaraan -->
                            <div class="form-group">
                                <label><b>Kewarganegaraan</b></label>
                                <select name="kewarganegaraan" id="kewarganegaraan" class="form-control" onchange="proteksiIdentitas()" required>
                                    <option value="WNI">Warga Negara Indonesia (WNI)</option>
                                    <option value="WNA">Warga Negara Asing (WNA)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Nama Pelapor -->
                            <div class="form-group">
                                <label><b>Nama Lengkap Pelapor</b></label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama sesuai kartu identitas" required>
                            </div>
                        </div>
                    </div>

                    <!-- Input NIK (Default Tampil) -->
                    <div class="form-group" id="kolom_nik">
                        <label><b>Nomor Induk Kependudukan (NIK)</b></label>
                        <input type="text" name="nik" id="input_nik" class="form-control" placeholder="Masukkan 16 digit NIK Anda" required>
                    </div>

                    <!-- Input Paspor/KITAS (Default Tersembunyi untuk WNA) -->
                    <div class="form-group" id="kolom_paspor" style="display:none;">
                        <label><b>Nomor Paspor / KITAS / KITAP</b></label>
                        <input type="text" name="no_paspor" id="input_paspor" class="form-control" placeholder="Masukkan Nomor Paspor atau Dokumen Keimigrasian">
                    </div>

                    <!-- Judul Masalah -->
                    <div class="form-group">
                        <label><b>Judul Pengaduan / Keluhan</b></label>
                        <input type="text" name="judul_pengaduan" class="form-control" placeholder="Contoh: Lampu Jalan Mati di RT 02 / Jalan Rusak" required>
                    </div>

                    <!-- Isi Pengaduan -->
                    <div class="form-group">
                        <label><b>Isi Laporan / Kronologi Kejadian</b></label>
                        <textarea name="isi_pengaduan" class="form-control" rows="5" placeholder="Ketikkan detail laporan Anda di sini, sertakan lokasi spesifik..." required></textarea>
                    </div>

                    <!-- Upload Foto Bukti -->
                    <div class="form-group">
                        <label><b>Foto Bukti Kejadian</b></label>
                        <input type="file" name="foto_bukti" class="form-control-file" accept="image/*" required>
                        <small class="text-danger">*Wajib melampirkan foto kondisi lapangan/bukti konkret (Format: JPG/PNG).</small>
                    </div>

                    <hr>
                    <div class="text-right">
                        <a href="index.php" class="btn btn-secondary mr-2">Kembali ke Beranda</a>
                        <button type="submit" name="kirim_pengaduan" class="btn btn-success px-4">Kirim Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>