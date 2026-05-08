<?php
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
$userRole = $isLoggedIn ? $_SESSION['user_role'] : '';
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?><div class="row g-0">
    <div class="col-12">
        <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="?page=home"><i class="bi bi-house-heart-fill"></i> My Web Munir</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link <?= $page == 'home' ? 'active' : '' ?>" href="?page=home">Home</a></li>
                        <li class="nav-item"><a class="nav-link <?= $page == 'about' ? 'active' : '' ?>" href="?page=about">About Me</a></li>
                        <li class="nav-item"><a class="nav-link <?= $page == 'contact' ? 'active' : '' ?>" href="?page=contact">Contact Me</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">My Studies</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="?page=level">Level Pendidikan</a></li>
                                <li><a class="dropdown-item" href="?page=studies">Data Studies</a></li>
                            </ul>
                        </li>
                    </ul>
                    <ul class="navbar-nav ms-auto">
                        <?php if ($isLoggedIn): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($userName) ?> 
                                    <span class="badge bg-light text-dark"><?= htmlspecialchars($userRole) ?></span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link <?= $page == 'login' ? 'active' : '' ?>" href="?page=login"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</div>