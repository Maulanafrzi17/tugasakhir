<?php
session_start();
// Menghubungkan ke folder config sesuai struktur project Anda
include "config/koneksi.php"; 

if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
}

if (isset($_POST['pengajuan'])) {
    $kewarganegaraan = $_POST['kewarganegaraan'];
    $nik_paspor      = ($kewarganegaraan == 'WNA') ? $_POST['no_paspor'] : $_POST['nik'];
    $nama            = $_POST['nama'];
    $jenis_surat     = $_POST['jenis_surat'];
    $keterangan      = $_POST['keterangan'];
    $status          = "Pending"; 

    // Proses upload berkas syarat (PDF)
    $nama_file       = $_FILES['file_pdf']['name'];
    $source          = $_FILES['file_pdf']['tmp_name'];
    $folder          = "assets/upload_pdf/";

    // Membuat folder jika belum ada
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if ($nama_file != "") {
        $file_baru = time() . "_" . $nama_file;
        move_uploaded_file($source, $folder . $file_baru);

        // Query simpan data ke tb_pengajuan
        $query = "INSERT INTO tb_pengajuan (kewarganegaraan, nik_paspor, nama, jenis_surat, keterangan, file_pdf, status) 
                  VALUES ('$kewarganegaraan', '$nik_paspor', '$nama', '$jenis_surat', '$keterangan', '$file_baru', '$status')";
        
        $simpan = mysqli_query($koneksi, $query);

        if ($simpan) {
            echo "<script>alert('Pengajuan Surat Berhasil Dikirim!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal mengirim pengajuan. Pastikan tabel tb_pengajuan sesuai.'); window.location='page_pengajuan.php';</script>";
        }
    } else {
        echo "<script>alert('Silakan upload dokumen pendukung format PDF!'); window.location='page_pengajuan.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengajuan Surat - Desa Kebonagung</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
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

    <div class="container my-5">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white text-center py-4">
                <h3>Formulir Pengajuan Surat Online</h3>
                <p class="mb-0">Layanan pengurusan surat administrasi Desa Kebonagung untuk WNI & WNA</p>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST" enctype="multipart/form-data">
                    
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
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama sesuai kartu identitas" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" id="kolom_nik">
                        <label><b>Nomor Induk Kependudukan (NIK)</b></label>
                        <input type="text" name="nik" id="input_nik" class="form-control" placeholder="Masukkan 16 digit NIK Anda" required>
                    </div>

                    <div class="form-group" id="kolom_paspor" style="display:none;">
                        <label><b>Nomor Paspor / KITAS / KITAP</b></label>
                        <input type="text" name="no_paspor" id="input_paspor" class="form-control" placeholder="Masukkan Nomor Paspor atau Dokumen Keimigrasian WNA">
                    </div>

                    <div class="form-group">
                        <label><b>Jenis Surat Yang Diajukan</b></label>
                        <select name="jenis_surat" class="form-control" required>
                            <option value="">-- Pilih Jenis Surat --</option>
                            <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                            <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu (SKTM)</option>
                            <option value="Surat Keterangan Usaha">Surat Keterangan Usaha (SKU)</option>
                            <option value="Surat Keterangan Kelahiran">Surat Keterangan Kelahiran</option>
                            <option value="Surat Keterangan Pindah">Surat Keterangan Pindah</option>
                            <option value="Surat Keterangan Kematian">Surat Keterangan Kematian</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><b>Keterangan / Keperluan</b></label>
                        <textarea name="keterangan" class="form-control" rows="4" placeholder="Tuliskan alasan atau keperluan pembuatan surat secara jelas..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label><b>Berkas Persyaratan (Format: PDF)</b></label>
                        <input type="file" name="file_pdf" class="form-control-file" accept="application/pdf" required>
                        <small class="text-muted d-block mt-1">*WNI: Scan KTP/KK. WNA: Scan Paspor & KITAS aktif.</small>
                    </div>

                    <hr class="mt-4">
                    <div class="d-flex justify-content-end">
                        <a href="index.php" class="btn btn-secondary mr-2">Kembali ke Beranda</a>
                        <button type="submit" name="pengajuan" class="btn btn-primary px-4">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>