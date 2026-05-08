<?php
require_once 'config/database.php';

// ======================== HANDLE ACTION ========================
$action = isset($_GET['act']) ? $_GET['act'] : 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// --- HAPUS DATA ---
if ($action == 'delete' && $id > 0) {
    // Ambil nama file foto sebelum hapus
    $q = mysqli_query($conn, "SELECT foto_sekolah FROM studies WHERE id = $id");
    $row = mysqli_fetch_assoc($q);
    if ($row && $row['foto_sekolah'] != 'default.jpg') {
        $file = __DIR__ . '/uploads/' . $row['foto_sekolah'];
        if (file_exists($file)) unlink($file);
    }
    mysqli_query($conn, "DELETE FROM studies WHERE id = $id");
    echo "<script>alert('Data dihapus'); window.location.href='?page=studies';</script>";
    exit();
}

// --- PROSES TAMBAH & EDIT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $idlevel = (int)$_POST['idlevel'];
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun_lulus']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $edit_id = isset($_POST['edit_id']) ? (int)$_POST['edit_id'] : 0;
    
    // Upload foto
    $foto = 'default.jpg';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $size = $_FILES['foto']['size'];
        if (in_array($ext, $allowed) && $size <= 2*1024*1024) {
            $new_name = time() . '_' . rand(1000,9999) . '.' . $ext;
            $target = __DIR__ . '/uploads/' . $new_name;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
                $foto = $new_name;
            }
        }
    }
    
    // Jika edit dan tidak upload foto baru, gunakan foto lama
    if ($edit_id > 0 && $foto == 'default.jpg' && isset($_POST['old_foto'])) {
        $foto = $_POST['old_foto'];
    }
    
    // Jika centang hapus foto
    if (isset($_POST['hapus_foto']) && $_POST['hapus_foto'] == '1') {
        if ($foto != 'default.jpg') {
            $old = __DIR__ . '/uploads/' . $foto;
            if (file_exists($old)) unlink($old);
        }
        $foto = 'default.jpg';
    }
    
    if ($edit_id > 0) {
        // UPDATE
        $query = "UPDATE studies SET 
                  nama='$nama', idlevel=$idlevel, tahun_lulus='$tahun', 
                  keterangan='$keterangan', foto_sekolah='$foto'
                  WHERE id=$edit_id";
        mysqli_query($conn, $query);
        echo "<script>alert('Data diupdate'); window.location.href='?page=studies';</script>";
    } else {
        // INSERT
        $query = "INSERT INTO studies (nama, idlevel, tahun_lulus, keterangan, foto_sekolah) 
                  VALUES ('$nama', $idlevel, '$tahun', '$keterangan', '$foto')";
        mysqli_query($conn, $query);
        echo "<script>alert('Data ditambahkan'); window.location.href='?page=studies';</script>";
    }
    exit();
}

// ---------------------- TAMPILKAN DATA ----------------------
$data_level = mysqli_query($conn, "SELECT * FROM level ORDER BY id ASC");
$data_studies = mysqli_query($conn, "SELECT studies.*, level.nama AS level_nama 
                                     FROM studies 
                                     LEFT JOIN level ON studies.idlevel = level.id 
                                     ORDER BY studies.id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Riwayat Pendidikan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bi bi-journal-bookmark-fill"></i> Manajemen Riwayat Pendidikan</h4>
            <a href="?page=studies&act=add" class="btn btn-light btn-sm">+ Tambah Baru</a>
        </div>
        <div class="card-body">
            <?php if ($action == 'add' || ($action == 'edit' && $id > 0)): ?>
                <!-- ==================== FORM TAMBAH / EDIT ==================== -->
                <?php 
                $edit_data = null;
                if ($action == 'edit' && $id > 0) {
                    $q = mysqli_query($conn, "SELECT * FROM studies WHERE id = $id");
                    $edit_data = mysqli_fetch_assoc($q);
                    if (!$edit_data) {
                        echo "<script>window.location.href='?page=studies';</script>";
                        exit();
                    }
                }
                ?>
                <h5><?= $edit_data ? 'Edit Data' : 'Tambah Data Baru' ?></h5>
                <form method="POST" enctype="multipart/form-data">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="edit_id" value="<?= $edit_data['id'] ?>">
                        <input type="hidden" name="old_foto" value="<?= htmlspecialchars($edit_data['foto_sekolah']) ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label>Nama Sekolah / Universitas</label>
                        <input type="text" name="nama" class="form-control" required value="<?= $edit_data ? htmlspecialchars($edit_data['nama']) : '' ?>">
                    </div>
                    <div class="mb-3">
                        <label>Jenjang Pendidikan</label>
                        <select name="idlevel" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php mysqli_data_seek($data_level, 0); while($lvl = mysqli_fetch_assoc($data_level)): ?>
                                <option value="<?= $lvl['id'] ?>" <?= ($edit_data && $edit_data['idlevel'] == $lvl['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lvl['nama']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tahun Lulus</label>
                        <input type="number" name="tahun_lulus" class="form-control" required value="<?= $edit_data ? $edit_data['tahun_lulus'] : '' ?>">
                    </div>
                    <div class="mb-3">
                        <label>Keterangan / Prestasi</label>
                        <textarea name="keterangan" class="form-control" rows="3"><?= $edit_data ? htmlspecialchars($edit_data['keterangan']) : '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Foto Sekolah</label>
                        <?php if ($edit_data && $edit_data['foto_sekolah']): ?>
                            <div class="mb-2">
                                <img src="uploads/<?= htmlspecialchars($edit_data['foto_sekolah']) ?>" width="80" height="80" style="object-fit:cover; border-radius:8px;">
                                <div class="form-check mt-1">
                                    <input type="checkbox" name="hapus_foto" value="1" class="form-check-input" id="hapusFoto">
                                    <label class="form-check-label text-danger" for="hapusFoto">Hapus foto ini</label>
                                </div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti (max 2MB, JPG/PNG/GIF).</small>
                        <div class="mt-2"><img id="preview" style="max-width:150px; display:none; border-radius:8px;"></div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="?page=studies" class="btn btn-secondary">Batal</a>
                </form>
            <?php else: ?>
                <!-- ==================== TABEL DATA ==================== -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th><th>Foto</th><th>Nama Sekolah</th><th>Jenjang</th><th>Tahun Lulus</th><th>Keterangan</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while($row = mysqli_fetch_assoc($data_studies)): 
                                $foto = htmlspecialchars($row['foto_sekolah'] ?: 'default.jpg');
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><img src="uploads/<?= $foto ?>" width="60" height="60" style="object-fit:cover; border-radius:8px;" onerror="this.src='uploads/default.jpg'"></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['level_nama']) ?></td>
                                <td><?= $row['tahun_lulus'] ?></td>
                                <td><?= htmlspecialchars(substr($row['keterangan'],0,80)) ?>...</td>
                                <td>
                                    <a href="?page=studies&act=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="?page=studies&act=delete&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if(mysqli_num_rows($data_studies)==0): ?>
                                <tr><td colspan="7" class="text-center">Belum ada data</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.querySelector('input[name="foto"]')?.addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    if(this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = (ev) => { preview.src = ev.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(this.files[0]);
    } else { preview.style.display = 'none'; }
});
</script>
</body>
</html>