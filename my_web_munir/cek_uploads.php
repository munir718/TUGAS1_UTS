<?php
echo "<h1>Cek Folder Uploads</h1>";

$folder = __DIR__ . '/uploads/';
echo "<p>Folder path: " . $folder . "</p>";

if (is_dir($folder)) {
    echo "<p style='color:green'>✅ Folder uploads ditemukan</p>";
    
    $files = scandir($folder);
    echo "<h2>Isi folder uploads:</h2>";
    echo "<ul>";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $file_path = 'uploads/' . $file;
            echo "<li>";
            echo "<strong>$file</strong> - ";
            echo "<img src='$file_path' width='50' height='50' style='border:1px solid #ddd;'>";
            echo " - <a href='$file_path' target='_blank'>Lihat Langsung</a>";
            echo "</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>❌ Folder uploads TIDAK DITEMUKAN!</p>";
    echo "<p>Buat folder: <code>C:\\xampp\\htdocs\\my_web_munir\\uploads\\</code></p>";
}

echo "<hr>";
echo "<a href='studies_simple.php' class='btn btn-primary'>Kembali ke Studies</a>";
?>