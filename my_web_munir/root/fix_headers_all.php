<?php
// File: fix_headers_all.php - Membersihkan BOM dan spasi dari semua file PHP

$folders = [
    __DIR__,
    __DIR__ . '/config',
    __DIR__ . '/pages',
    __DIR__ . '/crud/level',
    __DIR__ . '/crud/studies',
    __DIR__ . '/auth'
];

$files_to_fix = [];

foreach ($folders as $folder) {
    if (is_dir($folder)) {
        $php_files = glob($folder . '/*.php');
        $files_to_fix = array_merge($files_to_fix, $php_files);
    }
}

echo "<h1>Cleaning PHP Files - Remove BOM and Spaces</h1>";

foreach ($files_to_fix as $file) 
    $content = file_get_contents($file);
    $original = $content;
    
    // Hapus BOM (Byte Order Mark)
    if (substr($content, 0, 3) == "\xEF\xBB\xBF") {
        $content = substr($content, 3);
        echo "<p style='color:green'>✅ BOM removed from: " . basename($file) . "</p>";
    }
    
    // Hapus spasi/baris kosong di awal file SEBELUM <?php
    $content = preg_replace('/^\s*(<\?php)/', '$1', $content);
    
    // Hapus spasi/baris kosong di akhir file SETELAH ?>
    $content = rtrim($content);
    
    // Hapus karakter tersembunyi
    $content = preg_replace('/\xEF\xBB\xBF/', '', $content);
    
    if ($content != $original) {
        file_put_contents($file, $content);
        echo "<p style='color:orange'>⚠️ Fixed: " . basename($file) . "</p>";
    } else {
        echo "<p>✅ OK: " . basename($file) . "</p>";
    }


echo "<hr>";
echo "<p><a href='index.php'>Kembali ke Website</a></p>";
