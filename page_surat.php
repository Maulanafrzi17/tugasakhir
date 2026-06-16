<?php
session_start();
if (file_exists("config/koneksi.php")) { include "config/koneksi.php"; } 
elseif (file_exists("admin/config.php")) { include "admin/config.php"; }

if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
}

$status_warga = (isset($_GET['type']) && $_GET['type'] == 'wna') ? 'WNA' : 'WNI';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengajuan Surat - Desa Kebonagung</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .header-surat { 
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); 
            color: white; 
            padding: 20px 0; 
            border-bottom: 4px solid #fff;
        }
        .card-custom { border-radius: 15px; border: none; }
        .form-control-lg { border-radius: 8px; font-weight: 500; }
        .btn-custom { border-radius: 8px; font-weight: bold; padding: 12px 25px; }
    </style>
</head>
<body class="bg-light">

    <header class="header-surat mb-5 shadow-sm">
        <div class="container-fluid px-5">
            <h4 class="mb-0 font-weight-bold text-uppercase"><i class="fas fa-file-alt mr-2"></i> Formulir Pelayanan Surat Online</h4>
            <small>Status Mode: <?php echo ($status_warga == 'WNI') ? 'Warga Asli Terdaftar (WNI)' : 'Bukan Warga / Pendatang (WNA)'; ?></small>
        </div>
    </header>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Tempat Munculnya Notifikasi Surat Terkirim (Tanpa Pindah Slide) -->
                <div id="notifikasi-area"></div>

                <div class="card card-custom shadow-lg p-4 mb-5">
                    
                    <?php if ($status_warga == 'WNI'): ?>
                        <!-- ==================== SLIDE 1: WARGA LOKAL TERDAFTAR ==================== -->
                        <h4 class="font-weight-bold text-center text-dark mb-4">PENGAJUAN SURAT WARGA ASLI KEBONAGUNG</h4>
                        <p class="text-muted text-center small mb-4">*Sistem otomatis mengenali identitas Anda saat NIK dimasukkan ke database</p>
                        
                        <!-- ID form diubah menjadi formSuratWni untuk dihandle oleh AJAX -->
                        <form id="formSuratWni">
                            <input type="hidden" name="kewarganegaraan" value="WNI">
                            <input type="hidden" name="nama" value="Warga Terdaftar Otomatis">
                            <input type="hidden" name="keterangan" value="Pengajuan surat mandiri warga lokal terdaftar">
                            <input type="hidden" name="ajax_pengajuan" value="1">
                            
                            <div class="form-group mb-4">
                                <label class="font-weight-bold text-secondary">Nomor Induk Kependudukan (NIK) :</label>
                                <input type="text" name="nik" class="form-control form-control-lg text-center font-weight-bold" placeholder="Masukkan 16 Digit NIK Anda" required style="letter-spacing: 2px;">
                            </div>

                            <div class="form-group mb-4">
                                <label class="font-weight-bold text-secondary">Pilih Jenis Surat Dokumen :</label>
                                <select name="jenis_surat" class="form-control form-control-lg" required>
                                    <option value="">-- Klik untuk Pilih Jenis Surat --</option>
                                    <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                                    <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu (SKTM)</option>
                                    <option value="Surat Keterangan Usaha">Surat Keterangan Usaha (SKU)</option>
                                    <option value="Surat Keterangan Kelahiran">Surat Keterangan Kelahiran</option>
                                    <option value="Surat Keterangan Pindah">Surat Keterangan Pindah</option>
                                    <option value="Surat Keterangan Kematian">Surat Keterangan Kematian</option>
                                </select>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <a href="page_surat.php?type=wna" class="btn btn-warning btn-custom text-dark mr-2"><i class="fas fa-user-friends mr-1"></i> Bukan Warga Kebonagung</a>
                                    <a href="index.php" class="btn btn-danger btn-custom"><i class="fas fa-sign-out-alt mr-1"></i> Keluar</a>
                                </div>
                                <button type="submit" class="btn btn-success btn-custom px-5"><i class="fas fa-paper-plane mr-2"></i> Kirim Surat</button>
                            </div>
                        </form>

                    <?php else: ?>
                        <!-- ==================== SLIDE 2: BUKAN WARGA / WARGA ASING (WNA) ==================== -->
                        <h4 class="font-weight-bold text-center text-primary mb-4">FORMULIR KHUSUS BUKAN WARGA KEBONAGUNG (WNA)</h4>
                        
                        <!-- ID form diubah menjadi formSuratWna untuk dihandle oleh AJAX -->
                        <form id="formSuratWna">
                            <input type="hidden" name="kewarganegaraan" value="WNA">
                            <input type="hidden" name="jenis_surat" value="Surat Keterangan Tempat Tinggal (SKTT)">
                            <input type="hidden" name="ajax_pengajuan" value="1">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Nomor Identitas (NIK / Paspor) :</label>
                                        <input type="text" name="no_paspor" class="form-control form-control-lg" placeholder="Ketik NIK / Paspor WNA" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Nama Lengkap Pemohon :</label>
                                        <input type="text" name="nama" class="form-control form-control-lg" placeholder="Masukkan nama sesuai kartu" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="font-weight-bold">Teks Keperluan / Alasan Pembuatan (Isi Manual) :</label>
                                <textarea name="keterangan" class="form-control form-control-lg" rows="5" placeholder="Tuliskan alasan atau keperluan pembuatan surat secara lengkap..." required></textarea>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-end">
                                <a href="page_surat.php" class="btn btn-secondary btn-custom mr-2"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
                                <button type="submit" class="btn btn-primary btn-custom px-5"><i class="fas fa-share-square mr-2"></i> Kirim Data</button>
                            </div>
                        </form>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT AJAX UTK MENGIRIM DATA TANPA REFRESH / PINDAH SLIDE -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        // Handle Kirim Surat Slide WNI & WNA via AJAX
        $("#formSuratWni, #formSuratWna").on("submit", function(e) {
            e.preventDefault(); // Menghentikan form refresh halaman asli
            
            var formData = $(this).serialize(); // Mengambil seluruh inputan form

            $.ajax({
                type: "POST",
                url: "proses_surat.php",
                data: formData,
                success: function(response) {
                    if(response.trim() == "sukses") {
                        // Jika sukses, munculkan alert bootstrap hijau tepat di atas form
                        $("#notifikasi-area").html(
                            '<div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius:10px; font-weight:bold;">' +
                            '<i class="fas fa-check-circle mr-2"></i> Surat Berhasil Terkirim ke Sistem Balai Desa!' +
                            '<button type="button" class="close" data-dismiss="dismiss" aria-label="Close" onclick="$(this).parent().remove();"><span aria-hidden="true">&times;</span></button>' +
                            '</div>'
                        );
                        // Reset form agar inputan kembali kosong siap digunakan lagi
                        $("#formSuratWni, #formSuratWna").trigger("reset");
                        // Scroll otomatis ke atas agar notifikasi terlihat jelas
                        $('html, body').animate({scrollTop:0}, 'slow');
                    } else {
                        // Jika gagal database, munculkan notifikasi merah
                        $("#notifikasi-area").html(
                            '<div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius:10px;">' +
                            '<i class="fas fa-exclamation-circle mr-2"></i> Gagal Mengirim: ' + response +
                            '</div>'
                        );
                    }
                }
            });
        });
    });
    </script>
</body>
</html>