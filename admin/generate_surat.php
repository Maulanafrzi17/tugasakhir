<?php
/**
 * generate_surat.php
 * 
 * Engine utama untuk generate PDF surat keterangan desa secara otomatis.
 * Mengambil data warga dari tabel `warga` berdasarkan NIK,
 * lalu mengisi template surat dan menyimpan file PDF ke folder output.
 *
 * Dipanggil oleh cek_surat.php saat admin mengubah status ke "Selesai".
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi database
if (file_exists("../config/koneksi.php")) { include "../config/koneksi.php"; } 
elseif (file_exists("config.php")) { include "config.php"; }

if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
}

// Include FPDF library
require_once(__DIR__ . '/../lib/fpdf.php');

/**
 * Class SuratPDF extends FPDF
 * Custom PDF class untuk generate surat keterangan desa
 */
class SuratPDF extends FPDF
{
    // Header Kop Surat
    function KopSurat()
    {
        // Logo desa (jika ada)
        $logo_path = __DIR__ . '/../assets/img/logo.png';
        if (file_exists($logo_path)) {
            // Lebar 18mm, tinggi otomatis (0) agar rasio tetap terjaga (tidak penyek)
            $this->Image($logo_path, 15, 10, 18, 0);
        }

        // Kop Surat - Header
        $this->SetFont('Times', 'B', 14);
        $this->Cell(0, 7, 'PEMERINTAH KABUPATEN BANTUL', 0, 1, 'C');
        $this->SetFont('Times', 'B', 13);
        $this->Cell(0, 7, 'KAPANEWON IMOGIRI', 0, 1, 'C');
        $this->SetFont('Times', 'B', 16);
        $this->Cell(0, 8, 'KALURAHAN KEBONAGUNG', 0, 1, 'C');

        // Alamat
        $this->SetFont('Times', '', 10);
        $this->Cell(0, 5, 'Alamat: Kebonagung, Imogiri, Bantul, Daerah Istimewa Yogyakarta 55782', 0, 1, 'C');

        // Garis pembatas kop
        $this->SetLineWidth(0.8);
        $this->Line(15, $this->GetY() + 2, 195, $this->GetY() + 2);
        $this->SetLineWidth(0.3);
        $this->Line(15, $this->GetY() + 4, 195, $this->GetY() + 4);
        $this->Ln(8);
    }

    // Footer halaman
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Times', 'I', 8);
        $this->SetTextColor(128);
        $this->Cell(0, 10, 'Dokumen ini diterbitkan secara digital oleh Sistem Pelayanan Desa Kebonagung', 0, 0, 'C');
    }
}

/**
 * Fungsi utama generate surat PDF
 * 
 * @param int $id_pengajuan - ID pengajuan dari tb_pengajuan
 * @param object $koneksi - Koneksi mysqli
 * @return string|false - Nama file PDF yang dihasilkan, atau false jika gagal
 */
function generateSuratPDF($id_pengajuan, $koneksi) 
{
    // 1. Ambil data pengajuan
    $q = mysqli_query($koneksi, "SELECT * FROM tb_pengajuan WHERE id_pengajuan='$id_pengajuan'");
    if (!$q || mysqli_num_rows($q) == 0) {
        return false;
    }
    $pengajuan = mysqli_fetch_assoc($q);

    $nik         = trim($pengajuan['nik_paspor']);
    $jenis_surat = $pengajuan['jenis_surat'];

    // 2. Ambil data warga dari tabel warga (jika NIK cocok)
    $data_warga = null;
    $q_warga = mysqli_query($koneksi, "SELECT * FROM warga WHERE nik='$nik' LIMIT 1");
    if ($q_warga && mysqli_num_rows($q_warga) > 0) {
        $data_warga = mysqli_fetch_assoc($q_warga);
    }

    // Data yang akan dipakai (prioritas: tabel warga, fallback: data pengajuan)
    $nama           = $data_warga ? $data_warga['nama'] : $pengajuan['nama'];
    $nik_display    = $nik;
    $jenis_kelamin  = $data_warga ? $data_warga['jenis_kelamin'] : '-';
    $tempat_lahir   = $data_warga ? $data_warga['tempat_lahir'] : '-';
    $tanggal_lahir  = $data_warga ? $data_warga['tanggal_lahir'] : '-';
    $alamat         = $data_warga ? $data_warga['alamat'] : '-';
    $pekerjaan      = $data_warga ? (empty($data_warga['pekerjaan']) || $data_warga['pekerjaan'] == '-' ? 'Belum Bekerja' : $data_warga['pekerjaan']) : '-';
    $status_kawin   = $data_warga ? (strtolower($data_warga['status_perkawinan']) == 'sudah' ? 'Kawin' : 'Belum Kawin') : '-';
    $kewarganegaraan = $data_warga ? (isset($data_warga['kewarganegaraan']) ? $data_warga['kewarganegaraan'] : 'Indonesia') : $pengajuan['kewarganegaraan'];
    $agama          = $data_warga && isset($data_warga['agama']) ? $data_warga['agama'] : 'Islam';
    $keterangan     = $pengajuan['keterangan'];

    // Format tanggal lahir
    if ($tanggal_lahir != '-' && $tanggal_lahir != '') {
        $tgl_obj = DateTime::createFromFormat('Y-m-d', $tanggal_lahir);
        if ($tgl_obj) {
            $bulan_id = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $tanggal_lahir_formatted = $tgl_obj->format('d') . ' ' . $bulan_id[(int)$tgl_obj->format('m')] . ' ' . $tgl_obj->format('Y');
        } else {
            $tanggal_lahir_formatted = $tanggal_lahir;
        }
    } else {
        $tanggal_lahir_formatted = '-';
    }

    // Nomor surat otomatis
    $nomor_surat = generateNomorSurat($jenis_surat, $id_pengajuan);

    // Tanggal terbit surat
    $bulan_id = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $tanggal_terbit = date('d') . ' ' . $bulan_id[(int)date('m')] . ' ' . date('Y');

    // 3. Buat PDF
    $pdf = new SuratPDF('P', 'mm', 'A4');
    $pdf->SetAutoPageBreak(true, 20);
    $pdf->AddPage();
    $pdf->KopSurat();

    // Judul Surat
    $pdf->SetFont('Times', 'BU', 14);
    $pdf->Cell(0, 8, strtoupper($jenis_surat), 0, 1, 'C');
    $pdf->SetFont('Times', '', 11);
    $pdf->Cell(0, 6, 'Nomor: ' . $nomor_surat, 0, 1, 'C');
    $pdf->Ln(6);

    // Isi surat sesuai jenis
    $pdf->SetFont('Times', '', 12);

    // Paragraf pembuka
    $pdf->SetX(20);
    $pdf->MultiCell(170, 7, 'Yang bertanda tangan di bawah ini, Lurah Kebonagung, Kapanewon Imogiri, Kabupaten Bantul, Daerah Istimewa Yogyakarta, menerangkan bahwa:', 0, 'L');
    $pdf->Ln(4);

    // Data identitas dalam format tabel
    $col1 = 55; // Lebar kolom label
    $col2 = 5;  // Lebar kolom titik dua
    $col3 = 110; // Lebar kolom isi
    $x_start = 25;
    $line_h = 7;

    $identitas = [
        ['Nama Lengkap', strtoupper($nama)],
        ['NIK', $nik_display],
        ['Jenis Kelamin', $jenis_kelamin],
        ['Tempat, Tgl Lahir', $tempat_lahir . ', ' . $tanggal_lahir_formatted],
        ['Agama', $agama],
        ['Pekerjaan', $pekerjaan],
        ['Status Perkawinan', $status_kawin],
        ['Kewarganegaraan', $kewarganegaraan],
        ['Alamat', $alamat],
    ];

    foreach ($identitas as $item) {
        $pdf->SetX($x_start);
        $pdf->SetFont('Times', '', 12);
        $pdf->Cell($col1, $line_h, $item[0], 0, 0, 'L');
        $pdf->Cell($col2, $line_h, ':', 0, 0, 'C');
        
        // Nama dibuat bold
        if ($item[0] == 'Nama Lengkap') {
            $pdf->SetFont('Times', 'B', 12);
        }
        $pdf->Cell($col3, $line_h, $item[1], 0, 1, 'L');
    }

    $pdf->Ln(4);

    // Paragraf isi surat berdasarkan jenis
    $pdf->SetFont('Times', '', 12);
    $pdf->SetX(20);
    $isi_surat = getIsiSurat($jenis_surat, $nama, $alamat, $keterangan);
    $pdf->MultiCell(170, 7, $isi_surat, 0, 'J');
    $pdf->Ln(3);

    // Paragraf penutup
    $pdf->SetX(20);
    $pdf->MultiCell(170, 7, 'Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.', 0, 'J');
    $pdf->Ln(8);

    // Tanda tangan
    $pdf->SetX(120);
    $pdf->Cell(70, 7, 'Kebonagung, ' . $tanggal_terbit, 0, 1, 'C');
    $pdf->SetX(120);
    $pdf->SetFont('Times', 'B', 12);
    $pdf->Cell(70, 7, 'Lurah Kebonagung', 0, 1, 'C');
    $pdf->Ln(25);
    $pdf->SetX(120);
    $pdf->SetFont('Times', 'BU', 12);
    $pdf->Cell(70, 7, 'KEPALA MANISO', 0, 1, 'C');

    // 4. Simpan PDF ke file
    $output_dir = __DIR__ . '/../upload/surat/generated/';
    if (!is_dir($output_dir)) {
        mkdir($output_dir, 0777, true);
    }

    $kode_surat = getKodeSurat($jenis_surat);
    $filename = $kode_surat . '_' . $nik . '_' . time() . '.pdf';
    $filepath = $output_dir . $filename;

    $pdf->Output('F', $filepath);

    // 5. Update database dengan nama file surat jadi
    mysqli_query($koneksi, "UPDATE tb_pengajuan SET file_surat_jadi='$filename' WHERE id_pengajuan='$id_pengajuan'");

    return $filename;
}

/**
 * Generate nomor surat otomatis
 */
function generateNomorSurat($jenis_surat, $id_pengajuan) 
{
    $kode = getKodeSurat($jenis_surat);
    $nomor = str_pad($id_pengajuan, 3, '0', STR_PAD_LEFT);
    $bulan_romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    $bulan = $bulan_romawi[(int)date('m')];
    $tahun = date('Y');
    
    return "$nomor/$kode/Kel.Kbn/$bulan/$tahun";
}

/**
 * Dapatkan kode surat dari jenis surat
 */
function getKodeSurat($jenis_surat) 
{
    $kode_map = [
        'Surat Keterangan Domisili'     => 'SKD',
        'Surat Keterangan Tidak Mampu'  => 'SKTM',
        'Surat Keterangan Usaha'        => 'SKU',
        'Surat Keterangan Kelahiran'    => 'SKL',
        'Surat Keterangan Pindah'       => 'SKP',
        'Surat Keterangan Kematian'     => 'SKK',
    ];
    
    return isset($kode_map[$jenis_surat]) ? $kode_map[$jenis_surat] : 'SK';
}

/**
 * Dapatkan isi paragraf surat berdasarkan jenis
 */
function getIsiSurat($jenis_surat, $nama, $alamat, $keterangan) 
{
    switch ($jenis_surat) {
        case 'Surat Keterangan Domisili':
            return "Adalah benar warga tersebut di atas berdomisili dan bertempat tinggal di wilayah Kalurahan Kebonagung, Kapanewon Imogiri, Kabupaten Bantul, Daerah Istimewa Yogyakarta. Surat keterangan domisili ini diterbitkan atas permintaan yang bersangkutan untuk keperluan administrasi.";

        case 'Surat Keterangan Tidak Mampu':
            return "Adalah benar warga tersebut di atas termasuk dalam keluarga kurang mampu / tidak mampu dan bertempat tinggal di wilayah Kalurahan Kebonagung. Surat keterangan ini diberikan untuk keperluan pengajuan bantuan sosial, keringanan biaya pendidikan, atau keperluan administrasi lainnya.";

        case 'Surat Keterangan Usaha':
            return "Adalah benar warga tersebut di atas memiliki usaha dan menjalankan kegiatan usaha di wilayah Kalurahan Kebonagung, Kapanewon Imogiri, Kabupaten Bantul. Surat keterangan usaha ini diterbitkan untuk keperluan pengajuan perizinan, permodalan, atau administrasi lainnya.";

        case 'Surat Keterangan Kelahiran':
            return "Adalah benar telah lahir seorang anak dari warga tersebut di atas yang bertempat tinggal di wilayah Kalurahan Kebonagung, Kapanewon Imogiri, Kabupaten Bantul, Daerah Istimewa Yogyakarta. Surat keterangan kelahiran ini diterbitkan untuk keperluan pencatatan sipil dan administrasi kependudukan.";

        case 'Surat Keterangan Pindah':
            return "Adalah benar warga tersebut di atas bermaksud untuk pindah domisili dari wilayah Kalurahan Kebonagung, Kapanewon Imogiri, Kabupaten Bantul, Daerah Istimewa Yogyakarta. Surat keterangan pindah ini diterbitkan untuk keperluan administrasi kependudukan di tempat tujuan.";

        case 'Surat Keterangan Kematian':
            return "Dengan ini menerangkan bahwa warga tersebut di atas telah meninggal dunia di wilayah Kalurahan Kebonagung, Kapanewon Imogiri, Kabupaten Bantul, Daerah Istimewa Yogyakarta. Surat keterangan kematian ini diterbitkan untuk keperluan pencatatan sipil dan administrasi kependudukan.";

        default:
            return "Adalah benar warga tersebut di atas merupakan penduduk yang berdomisili di wilayah Kalurahan Kebonagung, Kapanewon Imogiri, Kabupaten Bantul, Daerah Istimewa Yogyakarta. " . (!empty($keterangan) ? "Keterangan: " . $keterangan : "");
    }
}

// ==================== HANDLE DIRECT REQUEST ====================
// Jika dipanggil langsung via POST (dari cek_surat.php)
if (isset($_POST['generate_pdf']) && isset($_POST['id_pengajuan'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_pengajuan']);
    $result = generateSuratPDF($id, $koneksi);
    
    if ($result) {
        echo "sukses|" . $result;
    } else {
        echo "gagal|Data pengajuan tidak ditemukan";
    }
    exit();
}

// Jika dipanggil via GET (untuk preview/download PDF)
if (isset($_GET['download']) && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $q = mysqli_query($koneksi, "SELECT file_surat_jadi FROM tb_pengajuan WHERE id_pengajuan='$id'");
    if ($q && mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        if (!empty($row['file_surat_jadi'])) {
            $file_path = __DIR__ . '/../upload/surat/generated/' . $row['file_surat_jadi'];
            if (file_exists($file_path)) {
                header('Content-Type: application/pdf');
                header('Content-Disposition: inline; filename="' . $row['file_surat_jadi'] . '"');
                header('Content-Length: ' . filesize($file_path));
                readfile($file_path);
                exit();
            }
        }
    }
    echo "File surat tidak ditemukan.";
    exit();
}
?>
