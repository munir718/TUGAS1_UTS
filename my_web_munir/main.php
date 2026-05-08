<main class="col-md-9 main-content">
    <?php
    // Memuat halaman sesuai dengan parameter $page dari index.php
    $page_file = __DIR__ . '/pages/' . $page . '.php';
    
    if (file_exists($page_file)) {
        include $page_file;
    } else {
        echo '<div class="alert alert-danger">Halaman tidak ditemukan.</div>';
    }
    ?>
</main>