<?php
ob_start();
require_once __DIR__ . '/../../config/database.php';

// Handle Create
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'create') {
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $query = "INSERT INTO level (nama) VALUES ('$nama')";
        mysqli_query($conn, $query);
        echo '<script>window.location.href = "?page=level";</script>';
        exit();
    } elseif ($_POST['action'] == 'edit') {
        $id = (int)$_POST['id'];
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $query = "UPDATE level SET nama='$nama' WHERE id=$id";
        mysqli_query($conn, $query);
        echo '<script>window.location.href = "?page=level";</script>';
        exit();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $check = mysqli_query($conn, "SELECT * FROM studies WHERE idlevel=$id");
    if (mysqli_num_rows($check) > 0) {
        $error = "Tidak dapat menghapus level karena masih memiliki data studies!";
    } else {
        mysqli_query($conn, "DELETE FROM level WHERE id=$id");
        echo '<script>window.location.href = "?page=level";</script>';
        exit();
    }
}

$query = "SELECT * FROM level ORDER BY id ASC";
$result = mysqli_query($conn, $query);

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_query = mysqli_query($conn, "SELECT * FROM level WHERE id=$edit_id");
    $edit_data = mysqli_fetch_assoc($edit_query);
}
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h2><i class="bi bi-bar-chart-steps"></i> Manajemen Level Pendidikan</h2>
        <p class="text-muted">Kelola data jenjang pendidikan (SD, SMP, SMA,).</p>
        <hr>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-plus-circle"></i> <?= $edit_data ? 'Edit Level' : 'Tambah Level Baru' ?>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="<?= $edit_data ? 'edit' : 'create' ?>">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Level <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required 
                               value="<?= $edit_data ? htmlspecialchars($edit_data['nama']) : '' ?>"
                               placeholder="Contoh: TK, SD, SMP, SMA, S1, S2">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
                    </button>
                    <?php if ($edit_data): ?>
                        <a href="?page=level" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="bi bi-table"></i> Daftar jenjang Pendidikan
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Level</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)): 
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td>
                                    <a href="?page=level&edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="#" 
                                       onclick="confirmDelete(<?= $row['id'] ?>, '<?= addslashes($row['nama']) ?>')" 
                                       class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($result) == 0): ?>
                            <tr>
                                <td colspan="3" class="text-center">Belum ada data level</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, nama) {
    if (confirm('Yakin ingin menghapus level "' + nama + '"?')) {
        window.location.href = '?page=level&delete=' + id;
    }
}
</script>
<?php
ob_end_flush();
?>