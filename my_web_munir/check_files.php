<?php
// File: check_files.php - Cek file yang ada di server
echo "<h1>Check Files di My Web Munir</h1>";
echo "<h2>Root Folder: " . __DIR__ . "</h2>";

$files = scandir(__DIR__);
echo "<ul>";
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        if (is_dir($file)) {
            echo "<li><strong>📁 $file/</strong></li>";
        } else {
            echo "<li>📄 $file</li>";
        }
    }
}
echo "</ul>";

echo "<h2>Test Link:</h2>";
echo "<ul>";
echo "<li><a href='index.php'>Home</a></li>";
echo "<li><a href='logout.php'>Logout</a> - " . (file_exists('logout.php') ? "<span style='color:green'>✅ File ada</span>" : "<span style='color:red'>❌ File TIDAK ada</span>") . "</li>";
echo "<li><a href='login_process.php'>Login Process</a> - " . (file_exists('login_process.php') ? "<span style='color:green'>✅ File ada</span>" : "<span style='color:red'>❌ File TIDAK ada</span>") . "</li>";
echo "</ul>";
?>