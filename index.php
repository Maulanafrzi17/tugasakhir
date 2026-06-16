<?php
session_start();
// Menghubungkan ke konfigurasi database Anda
if (file_exists("config/koneksi.php")) { include "config/koneksi.php"; } 
elseif (file_exists("admin/config.php")) { include "admin/config.php"; }

if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PORTAL RESMI KALURAHAN KEBONAGUNG IMOGIRI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body, html { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f7f9fa; }
        
        .header-premium {
            background: linear-gradient(135deg, #114b3e 0%, #1a5f7a 100%);
            border-bottom: 5px solid #f5af19; padding: 20px 0; color: #ffffff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .hero-welcome-hd {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white; border-radius: 15px; padding: 30px; text-align: center;
            font-weight: 800; font-size: 32px; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            box-shadow: 0 6px 20px rgba(17, 153, 142, 0.3);
        }

        .carousel-hd { border-radius: 15px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .carousel-item img { width: 100%; height: 480px; object-fit: cover; }
        
        .menu-grid-btn {
            display: block; width: 100%; margin-bottom: 18px; font-weight: 700;
            text-align: left; padding: 18px 25px; font-size: 17px; border: none;
            border-radius: 12px; color: white; transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        }
        .menu-grid-btn:hover { transform: translateY(-4px); box-shadow: 0 12px 20px rgba(0,0,0,0.15); filter: brightness(1.1); }
        
        .color-notif { background: linear-gradient(135deg, #f12711 0%, #f5af19 100%); }
        .color-profil { background: linear-gradient(135deg, #203a43 0%, #2c5364 100%); }
        .color-surat { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .color-aduan { background: linear-gradient(135deg, #e65c00 0%, #f9d423 100%); }
        .color-status { background: linear-gradient(135deg, #141e30 0%, #243b55 100%); }

        .destination-card { border: none; border-radius: 12px; overflow: hidden; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .destination-card img { height: 200px; width: 100%; object-fit: cover; }
        .card-event-hd { border: none; border-radius: 15px; padding: 30px; text-align: center; color: white; }
    </style>
</head>
<body class="bg-light">

    <header class="header-premium mb-4 shadow-lg">
        <div class="container-fluid px-5 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="assets/img/logo.png" width="42" height="42" class="mr-3 rounded shadow-sm" alt="Logo" style="object-fit: contain;">
                <div>
                    <h2 class="mb-0 font-weight-bold text-uppercase" style="letter-spacing: 1px; font-size: 24px;">Kalurahan Kebonagung</h2>
                    <small class="text-light"><i class="fas fa-map-marker-alt text-warning mr-1"></i> Kapanewon Imogiri, Kabupaten Bantul, Daerah Istimewa Yogyakarta</small>
                </div>
            </div>
            <a href="admin/login.php" class="btn btn-light font-weight-bold text-dark px-4 shadow-sm" style="border-radius: 8px;"><i class="fas fa-user-shield mr-2 text-primary"></i>Panel Admin</a>
        </div>
    </header>

    <div class="container-fluid px-5">
        <div class="hero-welcome-hd mb-4 shadow">
            ( KEBONAGUNG: The Harmony of Nature and Culture )
        </div>

        <div class="row mb-5">
            <div class="col-xl-7 col-lg-6 mb-4">
                <div id="carouselKebonagungHD" class="carousel slide carousel-hd" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#carouselKebonagungHD" data-slide-to="0" class="active"></li>
                        <li data-target="#carouselKebonagungHD" data-slide-to="1"></li>
                        <li data-target="#carouselKebonagungHD" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="foto2.png" class="d-block w-100" alt="Gapura Desa Wisata">
                            <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.6); border-radius: 8px;">
                                <h5 class="font-weight-bold">Gapura Desa Wisata Kebonagung</h5>
                                <p class="small">Sentra pertanian, kebudayaan, kuliner, dan bendungan alami.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="foto3.png" class="d-block w-100" alt="Papan Kebonagung">
                            <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.6); border-radius: 8px;">
                                <h5 class="font-weight-bold">Bantul - Desa Kebonagung</h5>
                                <p class="small">Harmonisasi keasrian alam pedesaan dan kelestarian budaya lokal.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="foto4.png" class="d-block w-100" alt="Museum Tani">
                            <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.6); border-radius: 8px;">
                                <h5 class="font-weight-bold">Museum Tani Jawa Indonesia</h5>
                                <p class="small">Pusat edukasi perlengkapan dan sejarah kebudayaan agraris Jawa.</p>
                            </div>
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#carouselKebonagungHD" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </a>
                    <a class="carousel-control-next" href="#carouselKebonagungHD" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </a>
                </div>
            </div>

            <div class="col-xl-5 col-lg-6">
                <div class="card card-body shadow border-0 p-4 h-100" style="border-radius: 15px;">
                    <h4 class="font-weight-bold text-dark mb-4 border-bottom pb-2"><i class="fas fa-layer-group text-success mr-2"></i> LAYANAN MANDIRI WARGA</h4>
                    <button class="btn menu-grid-btn color-notif" data-toggle="modal" data-target="#modal1">
                        <i class="fas fa-bell fa-fw mr-3"></i>  Notifikasi (Jika ada acara atau Event)
                    </button>
                    <button class="btn menu-grid-btn color-profil" data-toggle="modal" data-target="#modal2">
                        <i class="fas fa-university fa-fw mr-3"></i>  Profil Kalurahan & Pamong Desa
                    </button>
                    <a href="page_surat.php" class="btn menu-grid-btn color-surat">
                        <i class="fas fa-file-signature fa-fw mr-3"></i>  Pengajuan Surat Mandiri (WNI / WNA)
                    </a>
                    <a href="page_pengaduan.php" class="btn menu-grid-btn color-aduan">
                        <i class="fas fa-bullhorn fa-fw mr-3"></i>  Pengaduan Keluhan Masyarakat
                    </a>
                    <button class="btn menu-grid-btn color-status" data-toggle="modal" data-target="#modal56">
                        <i class="fas fa-search fa-fw mr-3"></i>  Lacak Status Berkas & Tindakan Aduan
                    </button>
                </div>
            </div>
        </div>

        <h4 class="font-weight-bold text-dark mb-4"><i class="fas fa-images text-primary mr-2"></i> Destinasi Unggulan Wilayah Kebonagung</h4>
        <div class="row mb-5">
            <div class="col-md-4 mb-3">
                <div class="card destination-card">
                    <img src="foto4.png" alt="Museum Tani">
                    <div class="p-3">
                        <strong class="text-dark d-block">Museum Tani Jawa</strong>
                        <small class="text-muted">Edukasi budaya sejarah pertanian tradisional.</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card destination-card">
                    <img src="foto1.png" alt="Angkringan Imogiri">
                    <div class="p-3">
                        <strong class="text-dark d-block">Angkringan Viral Imogiri</strong>
                        <small class="text-muted">Kuliner estetik di tengah hamparan hijau persawahan.</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card destination-card">
                    <img src="foto2.png" alt="Desa Wisata">
                    <div class="p-3">
                        <strong class="text-dark d-block">Kawasan Desa Wisata</strong>
                        <small class="text-muted">Fasilitas homestay terpadu berwawasan agraris.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-calendar-day mr-2 text-warning"></i>AGENDA KEGIATAN AKTIF KALURAHAN</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body bg-light p-4">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card-event-hd shadow-sm" style="background: linear-gradient(135deg, #FF5f6d 0%, #FFC371 100%);">
                                <i class="fas fa-heartbeat fa-3x mb-3"></i>
                                <h4><b>Senam Masal</b></h4>
                                <hr class="border-white">
                                <p class="mb-0 font-weight-bold">Setiap Minggu Pagi</p>
                                <small>Lokasi: Area Terbuka Hijau Kebonagung</small>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card-event-hd shadow-sm" style="background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);">
                                <i class="fas fa-passport fa-3x mb-3"></i>
                                <h4><b>Layanan Pajak</b></h4>
                                <hr class="border-white">
                                <p class="mb-0 font-weight-bold">Loket Mobil Keliling PBB</p>
                                <small>Waktu: Pukul 08.00 WIB - Selesai</small>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card-event-hd shadow-sm" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                                <i class="fas fa-walking fa-3x mb-3"></i>
                                <h4><b>Jalan Sehat</b></h4>
                                <hr class="border-white">
                                <p class="mb-0 font-weight-bold">Pekan Budaya Desa Wisata</p>
                                <small>Rute: Lintasan Persawahan Imogiri</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary font-weight-bold px-4" data-dismiss="modal">Tombol Kembali</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal2" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-university text-info mr-2"></i>SUSUNAN PAMONG & PROFIL INSTANSI</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <img src="foto5.png" class="img-fluid rounded shadow mb-3" alt="Kantor Kelurahan" style="height: 250px; width: 100%; object-fit: cover;">
                            <h5 class="text-primary font-weight-bold">Visi & Misi</h5>
                            <p class="text-justify small text-muted">Menyelenggarakan sistem birokrasi pemerintahan desa yang dinamis, ramah investasi pariwisata, serta mewujudkan sistem otomasi berkas mandiri demi kemaslahatan warga lokal maupun warga asing pendatang.</p>
                        </div>
                        <div class="col-lg-6">
                            <h5 class="text-success font-weight-bold border-bottom pb-2">Struktur Organisasi Kalurahan</h5>
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-user-tie text-primary mr-2"></i> <b>Lurah / Lurah Utama :</b></span>
                                    <span class="badge badge-primary p-2">Kepala Maniso</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-user-edit text-info mr-2"></i> <b>Carik (Sekretaris) :</b></span>
                                    <span class="text-dark font-weight-bold">Staff Kelurahan</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-money-bill-wave text-success mr-2"></i> <b>Danarta (Bendahara) :</b></span>
                                    <span class="text-dark font-weight-bold">Bagian Keuangan</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-desktop text-secondary mr-2"></i> <b>Admin Sistem :</b></span>
                                    <span class="text-dark font-weight-bold">Pelayanan Umum</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Tombol Kembali</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal56" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-search-location mr-2 text-success"></i>LACAK BERKAS</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <form action="" method="POST">
                        <div class="form-group">
                            <label class="font-weight-bold">Masukkan NIK atau Nomor Paspor Pelapor:</label>
                            <input type="text" name="nik_cari" class="form-control form-control-lg text-center" placeholder="Ketik nomor identitas disini..." required style="border-radius: 8px; font-weight: bold;">
                        </div>
                        <button type="submit" name="btn_cari" class="btn btn-success btn-block btn-lg font-weight-bold shadow-sm" style="border-radius: 8px;">Mulai Lacak</button>
                    </form>

                    <?php
                    if (isset($_POST['btn_cari'])) {
                        $search = mysqli_real_escape_string($koneksi, $_POST['nik_cari']);
                        echo "<hr><h6 class='font-weight-bold text-center text-primary mb-3'>Hasil Pelacakan Identitas: ".$search."</h6>";

                        $q_surat = mysqli_query($koneksi, "SELECT * FROM tb_pengajuan WHERE nik_paspor='$search'");
                        if($q_surat && mysqli_num_rows($q_surat) > 0) {
                            while($d = mysqli_fetch_array($q_surat)) {
                                $status_badge = 'badge-warning';
                                if ($d['status'] == 'Proses') $status_badge = 'badge-info';
                                elseif ($d['status'] == 'Selesai') $status_badge = 'badge-success';
                                
                                echo "<div class='alert alert-light border p-3 mb-2 small' style='border-radius:8px;'>
                                        <span class='badge badge-success mb-1'><i class='fas fa-envelope mr-1'></i> DATA SURAT MANDIRI</span><br>
                                        <b>Jenis Surat:</b> ".$d['jenis_surat']."<br>
                                        <b>Keperluan:</b> ".$d['keterangan']."<br>
                                        <b>Status :</b> <span class='badge ".$status_badge."'>".$d['status']."</span>";
                                
                                // Tombol unduh PDF jika surat sudah selesai
                                if ($d['status'] == 'Selesai' && !empty($d['file_surat_jadi'])) {
                                    echo "<br><br><a href='admin/generate_surat.php?download=1&id=".$d['id_pengajuan']."' target='_blank' class='btn btn-success btn-sm font-weight-bold shadow-sm' style='border-radius: 8px;'>
                                            <i class='fas fa-file-pdf mr-2'></i> Unduh Surat PDF
                                          </a>";
                                } elseif ($d['status'] == 'Selesai') {
                                    echo "<br><small class='text-muted mt-1 d-block'><i class='fas fa-clock mr-1'></i> Surat sedang diproses oleh admin.</small>";
                                }
                                
                                echo "</div>";
                            }
                        }

                        $nama_t_aduan = "tb_pengaduan";
                        $chk = mysqli_query($koneksi, "SHOW TABLES LIKE 'responsi'");
                        if($chk && mysqli_num_rows($chk) > 0) { $nama_t_aduan = "responsi"; }

                        $col_nik = ($nama_t_aduan == "responsi") ? "nik" : "nik_paspor";
                        $q_aduan = mysqli_query($koneksi, "SELECT * FROM $nama_t_aduan WHERE $col_nik='$search'");
                        if($q_aduan && mysqli_num_rows($q_aduan) > 0) {
                            while($a = mysqli_fetch_array($q_aduan)) {
                                $v_jdl = isset($a['judul_pengaduan']) ? $a['judul_pengaduan'] : (isset($a['judul']) ? $a['judul'] : 'Laporan Keluhan');
                                echo "<div class='alert alert-light border p-3 mb-2 small' style='border-radius:8px;'>
                                        <span class='badge badge-danger mb-1'><i class='fas fa-bullhorn mr-1'></i> DATA PENGADUAN</span><br>
                                        <b>Aduan:</b> ".$v_jdl."<br>
                                        <b>Tindakan Admin:</b> <span class='badge badge-dark'>".$a['status']."</span>
                                      </div>";
                            }
                        }
                        
                        if((!$q_surat || mysqli_num_rows($q_surat) == 0) && (!$q_aduan || mysqli_num_rows($q_aduan) == 0)) {
                            echo "<div class='alert alert-warning text-center small font-weight-bold'>Maaf, nomor identitas kependudukan belum terdaftar.</div>";
                        }
                    }
                    ?>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Keluar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if(isset($_POST['btn_cari'])): ?>
    <script>$('#modal56').modal('show');</script>
    <?php endif; ?>
</body>
</html>