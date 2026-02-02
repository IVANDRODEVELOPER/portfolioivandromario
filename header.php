<?php include_once __DIR__ . '/../config/conexao.php'; include 'protect.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Tech Portfolio</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-code"></i>
            <span>DevAdmin</span>
        </div>
        <nav class="nav-links">
            <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
                <i class="fa-solid fa-chart-line"></i> <span>Dashboard</span>
            </a>
            <a href="projetos.php" class="<?= basename($_SERVER['PHP_SELF'])=='projetos.php'?'active':'' ?>">
                <i class="fa-solid fa-laptop-code"></i> <span>Projetos</span>
            </a>
            <a href="skills.php" class="<?= basename($_SERVER['PHP_SELF'])=='skills.php'?'active':'' ?>">
                <i class="fa-solid fa-microchip"></i> <span>Skills</span>
            </a>
            <a href="clientes.php" class="<?= basename($_SERVER['PHP_SELF'])=='clientes.php'?'active':'' ?>">
                <i class="fa-solid fa-building"></i> <span>Clientes</span>
            </a>
            <a href="sobre.php" class="<?= basename($_SERVER['PHP_SELF'])=='sobre.php'?'active':'' ?>">
                <i class="fa-solid fa-user-gear"></i> <span>Perfil</span>
            </a>
            <a href="mensagens.php" class="<?= basename($_SERVER['PHP_SELF'])=='mensagens.php'?'active':'' ?>">
                <i class="fa-solid fa-envelope"></i> <span>Mensagens</span>
            </a>
            <a href="../logout.php" style="margin-top: auto; color: var(--danger);">
                <i class="fa-solid fa-right-from-bracket"></i> <span>Sair</span>
            </a>
        </nav>
    </aside>
    <main class="main-content">
