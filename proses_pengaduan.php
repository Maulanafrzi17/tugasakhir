<?php
session_start();
if (file_exists("config/koneksi.php")) {
    include "config/koneksi.php";
} elseif (file_exists("admin/config.php")) {
    include "admin/config.php";
}

// OTOMATIS DETEKSI VARIABEL KONEKSI (Menghilangkan error Undefined Variable)
if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
    elseif (isset($link)) { $koneksi = $link; }
}

if (isset($_POST['kirim_pengaduan'])) {
    $kewarganegaraan = $_POST['kewarganegaraan'];
    $nik_paspor      = ($kewarganegaraan == 'WNA') ? $_POST['no_paspor'] : $_POST['nik'];
    $nama            = $_POST['nama'];
    $judul_pengaduan = $_POST['judul_pengaduan'];
    $isi_pengaduan   = $_POST['isi_pengaduan'];
    $status          = "Pending";

    $nama_foto       = $_FILES['foto_bukti']['name'];
    $source          = $_FILES['foto_bukti']['tmp_name'];
    $folder          = "upload/pengaduan/"; 

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    if ($nama_foto != "") {
        $foto_baru = time() . "_" . $nama_foto;
        
        if (move_uploaded_file($source, $folder . $foto_baru)) {
            
            $query = "INSERT INTO tb_pengaduan (kewarganegaraan, nik_paspor, nama, judul_pengaduan, isi_pengaduan, foto_bukti, status) 
                      VALUES ('$kewarganegaraan', '$nik_paspor', '$nama', '$judul_pengaduan', '$isi_pengaduan', '$foto_baru', '$status')";
            
            $simpan = mysqli_query($koneksi, $query);

            if ($simpan) {
                echo "<script>
                        alert('Pengaduan Anda berhasil dikirim!');
                        window.location='index.php';
                      </script>";
            } else {
                echo "<script>
                        alert('Gagal menyimpan pengaduan. Periksa tabel tb_pengaduan Anda.');
                        window.location='page_pengaduan.php';
                      </script>";
            }
        } else {
            echo "<script>
                    alert('Gagal mengunggah gambar bukti.');
                    window.location='page_pengaduan.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Wajib menyertakan foto bukti kejadian!');
                window.location='page_pengaduan.php';
              </script>";
    }
} else {
    header("Location: page_pengaduan.php");
    exit();
}
?>