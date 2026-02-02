<?php
session_start();
include 'config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header('Location: login.php?erro=empty');
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = :username");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin'] = $user['id'];
        $_SESSION['admin_name'] = $user['username'];
        header('Location: admin/dashboard.php');
        exit;
    } else {
        header('Location: login.php?erro=invalid');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
?>