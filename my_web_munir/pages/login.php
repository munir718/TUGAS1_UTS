<?php
$error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
unset($_SESSION['login_error']);

if (isset($_SESSION['user_id'])) {
    header("Location: index.php?page=home");
    exit();
}
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h2><i class="bi bi-key-fill"></i> Login Area</h2>
        <p>Silakan login untuk mengakses CRUD My Studies.</p>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login_process.php">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Login</button>
        </form>
        
        <div class="alert alert-info mt-3">
            <strong>Akun:</strong><br>
            User: <kbd>munir</kbd> / <kbd>abdulmunir</kbd><br>
            Admin: <kbd>admin123</kbd> / <kbd>abdul123</kbd>
        </div>
    </div>
</div>