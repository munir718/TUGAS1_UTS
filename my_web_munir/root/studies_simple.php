<?php
require_once 'config/database.php';

// Ambil data
$query = "SELECT studies.*, level.nama as level_nama 
          FROM studies 
          LEFT JOIN level ON studies.idlevel = level.id 
          ORDER BY studies.tahun_lulus DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Foto Studies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3>Manajemen Riwayat Pendidikan</h3>
        </div>
        <div class="card-body">
            <a href="?page=studies&action=create" class="btn btn-primary mb-3">Tambah Data</a>
            
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Sekolah</th>
                        <th>Jenjang</th>
                        <th>Tahun Lulus</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)): 
                        $foto = !empty($row['foto_sekolah']) ? $row['foto_sekolah'] : 'default1.jpg';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <img src="uploads/<?= $foto ?>" 
                                 width="50" 
                                 height="50" 
                                 style="object-fit: cover; border: 1px solid #ddd;"
                                 onerror="this.src='uploads/default1.jpg'">
                        </td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['level_nama']) ?></td>
                        <td><?= htmlspecialchars($row['tahun_lulus']) ?></td>
                        <td><?= htmlspecialchars(substr($row['keterangan'], 0, 50)) ?></td>
                        <td>
                            <a href="?page=studies&action=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?page=studies&delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>