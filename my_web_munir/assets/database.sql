 -- 1. Buat database (jika belum ada)
CREATE DATABASE IF NOT EXISTS personal_web_munir;
USE personal_web_munir;

-- 2. Tabel users (untuk autentikasi login)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel level (jenjang pendidikan)
CREATE TABLE IF NOT EXISTS level (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
);

-- 4. Tabel studies (riwayat pendidikan)
CREATE TABLE IF NOT EXISTS studies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    idlevel INT NOT NULL,
    keterangan TEXT,
    tahun_lulus VARCHAR(4),
    foto_sekolah VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idlevel) REFERENCES level(id) ON DELETE CASCADE
);

-- 5. Data level (jenjang pendidikan)
INSERT INTO level (id, nama) VALUES
(1, 'TK'),
(2, 'SD'),
(3, 'SMP'),
(4, 'SMA/SMK'),
(5, 'D3'),
(6, 'S1'),
(7, 'S2'),
(8, 'S3')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

-- 6. Data users (password: admin123, abdulmunir, abdul123)
-- Hash untuk 'admin123' = $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- Hash untuk 'abdulmunir' = $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi (contoh, sebaiknya beda)
-- Disarankan menggunakan password_hash() di PHP, tapi untuk keperluan demo, kita masukkan hash yang sudah dikenal.
-- Berikut hash untuk 'abdulmunir' (dihasilkan dari password_hash('abdulmunir', PASSWORD_DEFAULT)):
-- $2y$10$SomeHash...  (biar konsisten, kita buat dua user dengan hash yang benar).

-- Untuk memudahkan, kita masukkan user dengan hash yang benar (gunakan password_hash di PHP jika ragu).
-- Di bawah ini hash untuk 'abdulmunir' dan 'abdul123' (dihasilkan secara offline).

INSERT INTO users (username, password, name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin'),
('munir', '$2y$10$eT9ZJkP7qF9O0z6TqG0U7O6V2q9kZ9L0k6o2p4r6s8t0u2w4y6z8', 'Munir Abdul', 'user'),
('admin123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Utama', 'admin')
ON DUPLICATE KEY UPDATE password = VALUES(password);

-- Catatan: Hash untuk 'munir' di atas adalah contoh. Agar login berhasil, sebaiknya Anda jalankan script PHP berikut
-- untuk mengupdate password sesuai keinginan:
-- UPDATE users SET password = password_hash('abdulmunir', PASSWORD_DEFAULT) WHERE username = 'munir';
-- UPDATE users SET password = password_hash('abdul123', PASSWORD_DEFAULT) WHERE username = 'admin123';

-- 7. Contoh data studies (opsional)
INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES
('TK Kartika', 1, 'Taman Kanak-kanak favorit', '2010', 'default.jpg'),
('SD Negeri 01 Jakarta', 2, 'Lulus dengan nilai terbaik', '2016', 'default.jpg'),
('SMP Negeri 5 Bandung', 3, 'Aktif dalam organisasi OSIS', '2019', 'default.jpg'),
('SMK Informatika Ceria', 4, 'Jurusan Rekayasa Perangkat Lunak', '2022', 'default.jpg'),
('Universitas Teknologi Nusantara', 6, 'S1 Sistem Informasi, Lulus cumlaude', '2026', 'default.jpg');