<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : '';

$valid_pages = ['home', 'about', 'contact', 'studies', 'login', 'level'];

if (!in_array($page, $valid_pages)) {
    $page = 'home';
}

require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Web Munir - Personal Home Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/cosmo/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body>

<div class="container-fluid p-0">
    <?php include 'header.php'; ?>
    <?php include 'menu.php'; ?>
    
    <div class="container mt-4">
        <div class="row">
            <?php include 'sidebar.php'; ?>
            
            <main class="col-md-9 main-content">
                <?php
                if ($page == 'level') {
                    if (!isset($_SESSION['user_id'])) {
                        echo '<div class="alert alert-warning">Anda harus login terlebih dahulu. <a href="?page=login" class="alert-link">Login disini</a></div>';
                    } else {
                        include 'crud/level/index.php';
                    }
                } elseif ($page == 'studies') {
                    if (!isset($_SESSION['user_id'])) {
                        echo '<div class="alert alert-warning">Anda harus login terlebih dahulu. <a href="?page=login" class="alert-link">Login disini</a></div>';
                    } else {
                        // CEK ACTION CREATE ATAU EDIT
                        if ($action == 'create') {
                            if (file_exists('crud/studies/create.php')) {
                                include 'crud/studies/create.php';
                            } else {
                                echo '<div class="alert alert-danger">File create.php tidak ditemukan!</div>';
                            }
                        } elseif ($action == 'edit' && isset($_GET['id'])) {
                            if (file_exists('crud/studies/edit.php')) {
                                include 'crud/studies/edit.php';
                            } else {
                                echo '<div class="alert alert-danger">File edit.php tidak ditemukan!</div>';
                            }
                        } else {
                            include 'crud/studies/index.php';
                        }
                    }
                } else {
                    $page_file = __DIR__ . '/pages/' . $page . '.php';
                    if (file_exists($page_file)) {
                        include $page_file;
                    } else {
                        echo '<div class="alert alert-danger">Halaman tidak ditemukan.</div>';
                    }
                }
                ?>
            </main>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>