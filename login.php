<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-container">

<div class="login-card">
    <h2 style="text-align:center; margin-bottom:1.5rem;">Login Administrativo</h2>
    
    <?php if(isset($_GET['erro'])): ?>
        <div style="background:#fee2e2; color:#b91c1c; padding:0.75rem; border-radius:0.5rem; margin-bottom:1rem; text-align:center;">
            Credenciais inválidas!
        </div>
    <?php endif; ?>

    <form method="POST" action="processa_login.php">
        <div class="form-group">
            <label class="form-label">Usuário</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Senha</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; margin-top:1rem;">Entrar</button>
    </form>
    
    <div style="text-align:center; margin-top:1.5rem;">
        <a href="index.php" style="color:var(--primary); font-size:0.9rem;">&larr; Voltar ao Site</a>
    </div>
</div>

</body>
</html>
