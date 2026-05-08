<?php
require_once 'config/database.php';

// Hapus user lama
mysqli_query($conn, "DELETE FROM users");

// Buat user munir
$hash1 = password_hash('abdulmunir', PASSWORD_DEFAULT);
mysqli_query($conn, "INSERT INTO users (username, password, name, role) VALUES ('munir', '$hash1', 'Munir Abdulkadir', 'user')");

// Buat user admin123
$hash2 = password_hash('abdul123', PASSWORD_DEFAULT);
mysqli_query($conn, "INSERT INTO users (username, password, name, role) VALUES ('admin123', '$hash2', 'Administrator', 'admin')");

echo "User berhasil dibuat!<br>";
echo "munir / abdulmunir<br>";
echo "admin123 / abdul123<br>";
echo "<a href='index.php'>Kembali</a>";
?>