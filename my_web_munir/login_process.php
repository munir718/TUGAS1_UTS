<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            
            header("Location: index.php?page=home");
            exit();
        } else {
            $_SESSION['login_error'] = "Password salah!";
            header("Location: index.php?page=login");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Username tidak ditemukan!";
        header("Location: index.php?page=login");
        exit();
    }
} else {
    header("Location: index.php?page=login");
    exit();
}
?>