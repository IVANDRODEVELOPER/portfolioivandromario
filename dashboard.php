<?php
include 'header.php';

// Contadores
$proj_count = $pdo->query("SELECT COUNT(*) FROM projetos")->fetchColumn();
$skill_count = $pdo->query("SELECT COUNT(*) FROM skills")->fetchColumn();
$msg_count = $pdo->query("SELECT COUNT(*) FROM mensagens")->fetchColumn();
$client_count = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
?>

<div class="page-header">
    <div>
        <h2>Dashboard</h2>
        <p style="color: var(--text-muted);">Bem-vindo de volta, <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?>!</p>
    </div>
    <div style="font-size: 0.9rem; color: var(--text-muted);">
        <i class="fa-regular fa-calendar"></i> <?php echo date('d/m/Y'); ?>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php echo $proj_count; ?></h3>
            <p>Projetos/Artes</p>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-palette"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php echo $client_count; ?></h3>
            <p>Clientes</p>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php echo $msg_count; ?></h3>
            <p>Mensagens</p>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-envelope"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php echo $skill_count; ?></h3>
            <p>Habilidades</p>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3><i class="fa-solid fa-image"></i> Últimos Trabalhos</h3>
            <a href="projetos.php" class="btn btn-sm" style="background: var(--bg-input); font-size: 0.8rem;">Ver Todos</a>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 1rem;">
            <?php
            $stmt = $pdo->query("SELECT * FROM projetos ORDER BY id DESC LIMIT 4");
            while ($proj = $stmt->fetch()) {
                $img = $proj['imagem'] ? "../assets/images/projects/{$proj['imagem']}" : "https://via.placeholder.com/150";
                echo "
                <div style='background: var(--bg-dark); border-radius: 8px; overflow: hidden; border: 1px solid var(--border);'>
                    <img src='$img' style='width: 100%; height: 80px; object-fit: cover;'>
                    <div style='padding: 0.5rem;'>
                        <div style='font-size: 0.8rem; font-weight: bold; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;'>{$proj['titulo']}</div>
                        <div style='font-size: 0.7rem; color: var(--primary);'>{$proj['categoria']}</div>
                    </div>
                </div>";
            }
            ?>
        </div>
    </div>

    <div class="card">
        <h3><i class="fa-solid fa-bolt"></i> Ações Rápidas</h3>
        <div style="display: flex; flex-direction: column; gap: 0.8rem; margin-top: 1.5rem;">
            <a href="projetos.php" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Adicionar Projeto
            </a>
            <a href="clientes.php" class="btn btn-outline" style="border: 1px solid var(--border); color: white;">
                <i class="fa-solid fa-user-plus"></i> Adicionar Cliente
            </a>
            <a href="sobre.php" class="btn" style="background: var(--bg-input); color: white;">
                <i class="fa-solid fa-pen"></i> Editar Perfil
            </a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>