<?php
// Buat folder uploads jika belum ada
$upload_dir = __DIR__ . '/uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
    echo "✅ Folder uploads berhasil dibuat<br>";
}

// Buat file default1.jpg (base64 gambar placeholder)
$default_image = 'iVBORw0KGgoAAAANSUhEUgAAADwAAAA8CAYAAAA6/NlyAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAEVSURBVHgB7dixDcIwEIXhVxREQoAGGT0bdIyAGSjYghIJEW4T0DDCJeyQiiJFUfzvJqUv8qU7ffLZVgRBEAThywCklFJKKeWclVJKKaWcY1prVVVVTdPUdV3XdT0ej9fr9Xq/30opnefZ932O4zjP8zzPkySJ4zhiGIZhGBRFCaFpmjRN0zRN0zTleZ7neZ7ned/3JEkEQRAEQRCEhDnnnHMYY4wxAQAAAAAAAAAA8N8YY4wxxhhjjDHGGGOMMcYYY4wxxhhjjDHGGGOMMcYYY4wxxhhjjDHGGGOMMcYYY4wxxhhjjDHGGGOMMcYYY4wxxn9gjDHGGGOMMcYYY4wxxhhjjDHGGGOMMcYYY4wxxv9jvV6vJEmSJEkSAAAAAAAA/H8fBEEQhG8DVGXy/7pBnFgAAAAASUVORK5CYII=';

$file_path = $upload_dir . 'default1.jpg';
file_put_contents($file_path, base64_decode($default_image));

echo "✅ File default1.jpg berhasil dibuat di folder uploads<br>";
echo "<img src='uploads/default1.jpg' width='50' height='50' style='border:1px solid #ddd;'><br>";
echo "<a href='studies_simple.php' class='btn btn-success mt-3'>Kembali ke Studies</a>";
?>