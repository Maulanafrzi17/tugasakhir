-- =====================================================
-- MIGRATION: Auto-Fill PDF Surat Keterangan Desa
-- Jalankan query ini di phpMyAdmin pada database desa_db
-- =====================================================

-- 1. Tambahkan kolom file_surat_jadi di tb_pengajuan
--    Kolom ini menyimpan nama file PDF hasil generate otomatis
ALTER TABLE tb_pengajuan ADD COLUMN IF NOT EXISTS file_surat_jadi VARCHAR(255) DEFAULT NULL;

-- 2. Buat tabel jenis_surat jika belum ada
--    (Diperlukan oleh pengajuan.php yang sudah ada)
CREATE TABLE IF NOT EXISTS jenis_surat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_surat VARCHAR(100) NOT NULL,
    kode_surat VARCHAR(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 3. Insert data jenis surat (skip jika sudah ada)
INSERT IGNORE INTO jenis_surat (nama_surat, kode_surat) VALUES
('Surat Keterangan Domisili', 'SKD'),
('Surat Keterangan Tidak Mampu', 'SKTM'),
('Surat Keterangan Usaha', 'SKU'),
('Surat Keterangan Kelahiran', 'SKL'),
('Surat Keterangan Pindah', 'SKP'),
('Surat Keterangan Kematian', 'SKK');

-- 4. Buat folder output (jalankan manual di terminal jika perlu)
-- mkdir upload/surat/generated
