-- ============================================================================
-- DATABASE APLIKASI PARKIR
-- Untuk Ujian SMK
-- ============================================================================

-- Buat database
CREATE DATABASE IF NOT EXISTS parkir_db;
USE parkir_db;

-- ============================================================================
-- TABEL 1: tb_user
-- Menyimpan data pengguna sistem (Admin, Petugas, Owner)
-- ============================================================================
CREATE TABLE tb_user (
    id_user INT(11) NOT NULL AUTO_INCREMENT,
    nama_lengkap VARCHAR(50) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role ENUM('admin', 'petugas', 'owner') NOT NULL,
    status_aktif TINYINT(1) DEFAULT 1,
    PRIMARY KEY (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- TABEL 2: tb_kendaraan
-- Menyimpan data master kendaraan
-- ============================================================================
CREATE TABLE tb_kendaraan (
    id_kendaraan INT(11) NOT NULL AUTO_INCREMENT,
    plat_nomor VARCHAR(15) NOT NULL,
    jenis_kendaraan VARCHAR(20) NOT NULL,
    warna VARCHAR(20) NOT NULL,
    pemilik VARCHAR(100) NOT NULL,
    id_user INT(11) NOT NULL,
    PRIMARY KEY (id_kendaraan),
    FOREIGN KEY (id_user) REFERENCES tb_user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- TABEL 3: tb_tarif
-- Menyimpan tarif parkir per jenis kendaraan
-- ============================================================================
CREATE TABLE tb_tarif (
    id_tarif INT(11) NOT NULL AUTO_INCREMENT,
    jenis_kendaraan ENUM('motor', 'mobil', 'lainnya') NOT NULL,
    tarif_per_jam DECIMAL(10,0) NOT NULL,
    PRIMARY KEY (id_tarif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- TABEL 4: tb_area_parkir
-- Menyimpan data area parkir dan kapasitasnya
-- ============================================================================
CREATE TABLE tb_area_parkir (
    id_area INT(11) NOT NULL AUTO_INCREMENT,
    nama_area VARCHAR(50) NOT NULL,
    kapasitas INT(5) NOT NULL,
    terisi INT(5) DEFAULT 0,
    PRIMARY KEY (id_area)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- TABEL 5: tb_transaksi
-- Menyimpan transaksi parkir (masuk dan keluar)
-- ============================================================================
CREATE TABLE tb_transaksi (
    id_parkir INT(11) NOT NULL AUTO_INCREMENT,
    id_kendaraan INT(11) NOT NULL,
    waktu_masuk DATETIME NOT NULL,
    waktu_keluar DATETIME NULL,
    id_tarif INT(11) NULL,
    durasi_jam INT(5) NULL,
    biaya_total DECIMAL(10,0) NULL,
    status ENUM('masuk', 'keluar') DEFAULT 'masuk',
    id_user INT(11) NULL,
    id_area INT(11) NULL,
    PRIMARY KEY (id_parkir),
    FOREIGN KEY (id_kendaraan) REFERENCES tb_kendaraan(id_kendaraan) ON DELETE CASCADE,
    FOREIGN KEY (id_tarif) REFERENCES tb_tarif(id_tarif) ON DELETE SET NULL,
    FOREIGN KEY (id_user) REFERENCES tb_user(id_user) ON DELETE SET NULL,
    FOREIGN KEY (id_area) REFERENCES tb_area_parkir(id_area) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- TABEL 6: tb_log_aktivitas
-- Menyimpan log aktivitas pengguna
-- ============================================================================
CREATE TABLE tb_log_aktivitas (
    id_log INT(11) NOT NULL AUTO_INCREMENT,
    id_user INT(11) NOT NULL,
    aktivitas VARCHAR(100) NOT NULL,
    waktu_aktivitas DATETIME NOT NULL,
    PRIMARY KEY (id_log),
    FOREIGN KEY (id_user) REFERENCES tb_user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- DATA AWAL (SEEDER)
-- ============================================================================

-- Insert User Default
INSERT INTO tb_user (nama_lengkap, username, password, role, status_aktif) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1),
('Petugas Parkir', 'petugas', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas', 1),
('Owner', 'owner', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'owner', 1);

-- Password untuk semua user: password
-- Untuk admin123, petugas123, owner123 gunakan password_hash() di PHP

-- Insert Tarif Default
INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam) VALUES
('motor', 2000),
('mobil', 5000);

-- Insert Area Parkir Default
INSERT INTO tb_area_parkir (nama_area, kapasitas, terisi) VALUES
('Area A', 50, 0),
('Area B', 30, 0);

-- ============================================================================
-- INDEX UNTUK PERFORMA
-- ============================================================================

-- Index untuk pencarian cepat
CREATE INDEX idx_plat_nomor ON tb_kendaraan(plat_nomor);
CREATE INDEX idx_username ON tb_user(username);
CREATE INDEX idx_status ON tb_transaksi(status);
CREATE INDEX idx_waktu_masuk ON tb_transaksi(waktu_masuk);
CREATE INDEX idx_waktu_keluar ON tb_transaksi(waktu_keluar);

-- ============================================================================
-- VIEW UNTUK LAPORAN
-- ============================================================================

-- View untuk transaksi lengkap
CREATE VIEW v_transaksi_lengkap AS
SELECT 
    t.id_parkir,
    k.plat_nomor,
    k.jenis_kendaraan,
    k.warna,
    k.pemilik,
    t.waktu_masuk,
    t.waktu_keluar,
    t.durasi_jam,
    t.biaya_total,
    t.status,
    a.nama_area,
    u.nama_lengkap AS petugas,
    tf.tarif_per_jam
FROM tb_transaksi t
LEFT JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
LEFT JOIN tb_area_parkir a ON t.id_area = a.id_area
LEFT JOIN tb_user u ON t.id_user = u.id_user
LEFT JOIN tb_tarif tf ON t.id_tarif = tf.id_tarif;

-- View untuk laporan harian
CREATE VIEW v_laporan_harian AS
SELECT 
    DATE(waktu_keluar) AS tanggal,
    COUNT(*) AS jumlah_transaksi,
    SUM(biaya_total) AS total_pendapatan,
    SUM(CASE WHEN status = 'masuk' THEN 1 ELSE 0 END) AS kendaraan_masuk,
    SUM(CASE WHEN status = 'keluar' THEN 1 ELSE 0 END) AS kendaraan_keluar
FROM tb_transaksi
WHERE waktu_keluar IS NOT NULL
GROUP BY DATE(waktu_keluar);

-- ============================================================================
-- STORED PROCEDURE
-- ============================================================================

-- Procedure untuk hitung biaya parkir
DELIMITER //
CREATE PROCEDURE sp_hitung_biaya(
    IN p_id_parkir INT,
    IN p_waktu_keluar DATETIME
)
BEGIN
    DECLARE v_waktu_masuk DATETIME;
    DECLARE v_id_kendaraan INT;
    DECLARE v_jenis_kendaraan VARCHAR(20);
    DECLARE v_tarif DECIMAL(10,0);
    DECLARE v_durasi INT;
    DECLARE v_biaya DECIMAL(10,0);
    
    -- Ambil data transaksi
    SELECT waktu_masuk, id_kendaraan 
    INTO v_waktu_masuk, v_id_kendaraan
    FROM tb_transaksi 
    WHERE id_parkir = p_id_parkir;
    
    -- Ambil jenis kendaraan
    SELECT jenis_kendaraan 
    INTO v_jenis_kendaraan
    FROM tb_kendaraan 
    WHERE id_kendaraan = v_id_kendaraan;
    
    -- Ambil tarif
    SELECT tarif_per_jam 
    INTO v_tarif
    FROM tb_tarif 
    WHERE jenis_kendaraan = v_jenis_kendaraan;
    
    -- Hitung durasi (dalam jam, pembulatan ke atas)
    SET v_durasi = CEILING(TIMESTAMPDIFF(SECOND, v_waktu_masuk, p_waktu_keluar) / 3600);
    
    -- Hitung biaya
    SET v_biaya = v_durasi * v_tarif;
    
    -- Update transaksi
    UPDATE tb_transaksi 
    SET 
        waktu_keluar = p_waktu_keluar,
        durasi_jam = v_durasi,
        biaya_total = v_biaya,
        status = 'keluar'
    WHERE id_parkir = p_id_parkir;
    
    -- Return hasil
    SELECT v_durasi AS durasi, v_biaya AS biaya;
END //
DELIMITER ;

-- ============================================================================
-- TRIGGER
-- ============================================================================

-- Trigger untuk update jumlah terisi saat kendaraan masuk
DELIMITER //
CREATE TRIGGER trg_after_insert_transaksi
AFTER INSERT ON tb_transaksi
FOR EACH ROW
BEGIN
    IF NEW.status = 'masuk' THEN
        UPDATE tb_area_parkir 
        SET terisi = terisi + 1 
        WHERE id_area = NEW.id_area;
    END IF;
END //
DELIMITER ;

-- Trigger untuk update jumlah terisi saat kendaraan keluar
DELIMITER //
CREATE TRIGGER trg_after_update_transaksi
AFTER UPDATE ON tb_transaksi
FOR EACH ROW
BEGIN
    IF OLD.status = 'masuk' AND NEW.status = 'keluar' THEN
        UPDATE tb_area_parkir 
        SET terisi = terisi - 1 
        WHERE id_area = NEW.id_area;
    END IF;
END //
DELIMITER ;

-- ============================================================================
-- SELESAI
-- ============================================================================

-- Cek tabel yang sudah dibuat
SHOW TABLES;

-- Cek struktur tabel
DESCRIBE tb_user;
DESCRIBE tb_kendaraan;
DESCRIBE tb_tarif;
DESCRIBE tb_area_parkir;
DESCRIBE tb_transaksi;
DESCRIBE tb_log_aktivitas;
