<?php
echo "<h1>Test File Location</h1>";
echo "<p>File ini berjalan di: " . __FILE__ . "</p>";
echo "<p>Root folder: " . __DIR__ . "</p>";

// Cek apakah file logout.php ada di folder yang sama
$logout_path = __DIR__ . '/logout.php';
if (file_exists($logout_path)) {
    echo "<p style='color:green'>✅ File logout.php DITEMUKAN di: $logout_path</p>";
    echo "<a href='logout.php' class='btn'>Klik untuk test logout.php</a>";
} else {
    echo "<p style='color:red'>❌ File logout.php TIDAK DITEMUKAN di: $logout_path</p>";
    echo "<p>Silakan buat file logout.php di folder ini!</p>";
}

// Tampilkan semua file PHP di folder ini
echo "<h2>File PHP di folder ini:</h2>";
$files = glob("*.php");
echo "<ul>";
foreach ($files as $file) {
    echo "<li>$file</li>";
}
echo "</ul>";
?>