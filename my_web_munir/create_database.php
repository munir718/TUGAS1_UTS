<?php
// File: create_database.php - Jalankan sekali untuk membuat database

$host = 'localhost';
$user = 'root';
$password = '';

// Koneksi tanpa memilih database
$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "<h1>Setup Database Personal Web Munir</h1>";

// Buat database
$dbname = 'personal_web_munir';
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green'>✅ Database '<strong>$dbname</strong>' berhasil dibuat!</p>";
} else {
    die("<p style='color:red'>❌ Gagal membuat database: " . mysqli_error($conn) . "</p>");
}

// Pilih database
mysqli_select_db($conn, $dbname);

// Buat tabel users
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql_users)) {
    echo "<p style='color:green'>✅ Tabel 'users' berhasil dibuat!</p>";
} else {
    echo "<p style='color:red'>❌ Gagal membuat tabel users: " . mysqli_error($conn) . "</p>";
}

// Buat tabel level
$sql_level = "CREATE TABLE IF NOT EXISTS level (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
)";

if (mysqli_query($conn, $sql_level)) {
    echo "<p style='color:green'>✅ Tabel 'level' berhasil dibuat!</p>";
} else {
    echo "<p style='color:red'>❌ Gagal membuat tabel level: " . mysqli_error($conn) . "</p>";
}

// Buat tabel studies
$sql_studies = "CREATE TABLE IF NOT EXISTS studies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    idlevel INT NOT NULL,
    keterangan TEXT,
    tahun_lulus VARCHAR(4),
    foto_sekolah VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idlevel) REFERENCES level(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql_studies)) {
    echo "<p style='color:green'>✅ Tabel 'studies' berhasil dibuat!</p>";
} else {
    echo "<p style='color:red'>❌ Gagal membuat tabel studies: " . mysqli_error($conn) . "</p>";
}

// Insert data level
$sql_insert_level = "INSERT IGNORE INTO level (id, nama) VALUES 
    (1, 'TK'), (2, 'SD'), (3, 'SMP'), (4, 'SMA/SMK'), 
    (5, 'D3'), (6, 'S1'), (7, 'S2'), (8, 'S3')";

if (mysqli_query($conn, $sql_insert_level)) {
    echo "<p style='color:green'>✅ Data level berhasil ditambahkan!</p>";
} else {
    echo "<p style='color:orange'>⚠️ Gagal insert data level: " . mysqli_error($conn) . "</p>";
}

// Insert data users (password: admin123, user123)
$sql_insert_users = "INSERT IGNORE INTO users (id, username, password, name, role) VALUES 
    (1, 'admin', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin'),
    (2, 'user', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'User Biasa', 'user')";

if (mysqli_query($conn, $sql_insert_users)) {
    echo "<p style='color:green'>✅ Data users berhasil ditambahkan!</p>";
    echo "<p><strong>Akun Login:</strong><br>";
    echo "Username: <kbd>admin</kbd> | Password: <kbd>admin123</kbd><br>";
    echo "Username: <kbd>user</kbd> | Password: <kbd>user123</kbd></p>";
} else {
    echo "<p style='color:orange'>⚠️ Gagal insert data users: " . mysqli_error($conn) . "</p>";
}

// Insert sample data studies
$sql_insert_studies = "INSERT IGNORE INTO studies (id, nama, idlevel, keterangan, tahun_lulus) VALUES 
    (1, 'TK Kartika', 1, 'Taman Kanak-kanak favorit, aktif dalam kegiatan menggambar', '2010'),
    (2, 'SD Negeri 01 Jakarta', 2, 'Lulus dengan nilai terbaik, juara kelas', '2016'),
    (3, 'SMP Negeri 5 Bandung', 3, 'Aktif dalam organisasi OSIS, juara 1 olimpiade matematika', '2019'),
    (4, 'SMK Informatika Ceria', 4, 'Jurusan Rekayasa Perangkat Lunak, Juara 1 Lomba Web Design', '2022'),
    (5, 'Universitas Teknologi Nusantara', 6, 'S1 Sistem Informasi, Lulus cumlaude, IPK 3.85', '2026')";

if (mysqli_query($conn, $sql_insert_studies)) {
    echo "<p style='color:green'>✅ Sample data studies berhasil ditambahkan!</p>";
} else {
    echo "<p style='color:orange'>⚠️ Gagal insert sample studies: " . mysqli_error($conn) . "</p>";
}

// Buat folder uploads
$upload_dir = __DIR__ . '/uploads';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
    echo "<p style='color:green'>✅ Folder 'uploads' berhasil dibuat!</p>";
} else {
    echo "<p style='color:green'>✅ Folder 'uploads' sudah ada!</p>";
}

// Buat file default.jpg placeholder (opsional)
$default_img = $upload_dir . '/default.jpg';
if (!file_exists($default_img)) {
    // Buat placeholder sederhana (file kosong, lebih baik upload gambar default manual)
    echo "<p style='color:orange'>⚠️ Silakan tambahkan file 'default.jpg' ke folder uploads sebagai gambar default.</p>";
}

mysqli_close($conn);

echo "<hr>";
echo "<h2>✅ Setup selesai!</h2>";
echo "<p>Sekarang website siap digunakan.</p>";
echo "<p><a href='index.php' style='background:green; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>➡️ Buka Website</a></p>";
?>