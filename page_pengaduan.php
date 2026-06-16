<?php
session_start();
// Halaman ini tidak memerlukan koneksi database langsung karena proses simpan ditangani oleh proses_pengaduan.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan Masalah - Desa Kebonagung</title>
    
    <!-- PERBAIKAN: Menggunakan rel="stylesheet" yang benar agar desain Bootstrap aktif -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome untuk icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <script>
        function sesuaikanIdentitas() {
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

    <!-- NAVBAR DENGAN LOGO YANG SUDAH DIPERBAIKI JALURNYA -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <!-- PERBAIKAN: Jalur src logo diarahkan ke dalam folder admin -->
                <img src="admin/assets/img/logo.png" width="35" height="35" class="d-inline-block align-top mr-2" alt="Logo">
                <b>Desa Kebonagung</b>
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php"><i class="fas fa-home mr-1"></i> Beranda</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- KOTAK FORMULIR UTAMA -->
    <div class="container">
        <div class="card shadow border-0 mb-5">
            <div class="card-header bg-danger text-white text-center py-4">
                <h3>Formulir Pengaduan Masalah Warga</h3>
                <p class="mb-0">Laporkan keluhan atau masalah lingkungan Anda agar segera ditindaklanjuti</p>
            </div>
            <div class="card-body p-4">
                
                <!-- Form mengirimkan data secara aman ke proses_pengaduan.php -->
                <form action="proses_pengaduan.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><b>Kewarganegaraan</b></label>
                                <select name="kewarganegaraan" id="kewarganegaraan" class="form-control" onchange="sesuaikanIdentitas()" required>
                                    <option value="WNI">Warga Negara Indonesia (WNI)</option>
                                    <option value="WNA">Warga Negara Asing (WNA)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><b>Nama Lengkap Pelapor</b></label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                            </div>
                        </div>
                    </div>

                    <!-- Input NIK (WNI) -->
                    <div class="form-group" id="kolom_nik">
                        <label><b>Nomor Induk Kependudukan (NIK)</b></label>
                        <input type="text" name="nik" id="input_nik" class="form-control" placeholder="Masukkan 16 digit NIK Anda" required>
                    </div>

                    <!-- Input Paspor (WNA) -->
                    <div class="form-group" id="kolom_paspor" style="display:none;">
                        <label><b>Nomor Paspor / KITAS / KITAP</b></label>
                        <input type="text" name="no_paspor" id="input_paspor" class="form-control" placeholder="Masukkan Nomor Paspor WNA">
                    </div>

                    <div class="form-group">
                        <label><b>Judul Laporan / Pengaduan</b></label>
                        <input type="text" name="judul_pengaduan" class="form-control" placeholder="Contoh: Lampu Jalan Padam / Jalan Rusak" required>
                    </div>

                    <div class="form-group">
                        <label><b>Isi Laporan / Kronologi Masalah</b></label>
                        <textarea name="isi_pengaduan" class="form-control" rows="5" placeholder="Jelaskan detail keluhan beserta lokasi kejadian..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label><b>Foto Bukti Lapangan</b></label>
                        <input type="file" name="foto_bukti" class="form-control-file" accept="image/*" required>
                        <small class="text-muted d-block mt-1">Lampirkan foto fisik kondisi masalah (Format: JPG/PNG).</small>
                    </div>

                    <hr class="mt-4">
                    <div class="d-flex justify-content-end">
                        <a href="index.php" class="btn btn-secondary mr-2">Kembali ke Beranda</a>
                        <button type="submit" name="kirim_pengaduan" class="btn btn-danger px-4">Kirim Laporan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</body>
</html>