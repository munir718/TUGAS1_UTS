<?php
echo "<h1>Debug CRUD Studies</h1>";

// Cek file create.php
$create_file = __DIR__ . '/crud/studies/create.php';
if (file_exists($create_file)) {
    echo "<p style='color:green'>✅ File create.php ditemukan</p>";
} else {
    echo "<p style='color:red'>❌ File create.php TIDAK DITEMUKAN di: $create_file</p>";
}

// Cek file index.php
$index_file = __DIR__ . '/crud/studies/index.php';
if (file_exists($index_file)) {
    echo "<p style='color:green'>✅ File index.php ditemukan</p>";
} else {
    echo "<p style='color:red'>❌ File index.php TIDAK DITEMUKAN</p>";
}

// Cek koneksi database
require_once 'config/database.php';
if ($conn) {
    echo "<p style='color:green'>✅ Koneksi database OK</p>";
    
    // Cek tabel level
    $level_check = mysqli_query($conn, "SELECT COUNT(*) as total FROM level");
    $level_data = mysqli_fetch_assoc($level_check);
    echo "<p>📊 Jumlah data level: " . $level_data['total'] . "</p>";
    
    // Cek tabel studies
    $studies_check = mysqli_query($conn, "SELECT COUNT(*) as total FROM studies");
    $studies_data = mysqli_fetch_assoc($studies_check);
    echo "<p>📊 Jumlah data studies: " . $studies_data['total'] . "</p>";
}

echo "<hr>";
echo "<p><a href='?page=studies'>Kembali ke Studies</a></p>";
echo "<p><a href='?page=studies&action=create'>Coba buka create.php</a></p>";
?>