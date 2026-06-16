<?php
session_start();

if (file_exists("config/koneksi.php")) { include "config/koneksi.php"; } 
elseif (file_exists("admin/config.php")) { include "admin/config.php"; }

if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
}

// Memproses request kiriman dari AJAX
if (isset($_POST['ajax_pengajuan'])) {
    $kewarganegaraan = $_POST['kewarganegaraan'];
    $nik_paspor      = ($kewarganegaraan == 'WNA') ? $_POST['no_paspor'] : $_POST['nik'];
    $nama            = $_POST['nama'];
    $jenis_surat     = $_POST['jenis_surat'];
    $keterangan      = $_POST['keterangan'];
    $status          = "Pending"; 
    $file_pdf        = "tidak_ada.pdf"; 

    $query = "INSERT INTO tb_pengajuan (kewarganegaraan, nik_paspor, nama, jenis_surat, keterangan, file_pdf, status) 
              VALUES ('$kewarganegaraan', '$nik_paspor', '$nama', '$jenis_surat', '$keterangan', '$file_pdf', '$status')";
    
    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        // Mengembalikan teks sukses murni ke AJAX JavaScript
        echo "sukses";
    } else {
        echo "Gagal menyimpan data ke database. " . mysqli_error($koneksi);
    }
    exit();
}
?>