<?php
include 'config/conexao.php';
$sobre = $pdo->query("SELECT * FROM sobre WHERE id = 1")->fetch();
$projetos = $pdo->query("SELECT * FROM projetos ORDER BY id DESC");
$skills_stmt = $pdo->query("SELECT * FROM skills ORDER BY nivel DESC");
$skills = $skills_stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all to array for reuse
$clientes = $pdo->query("SELECT * FROM clientes ORDER BY id DESC");

// Handle Contact Form
$msg_sent = false;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $sobre['titulo'] ?? 'Portfólio Tech'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Navbar (Optional for frontend) -->
<nav style="position: absolute; width: 100%; padding: 1.5rem; display: flex; justify-content: flex-end; align-items: center; z-index: 10;">
    <div style="display: flex; gap: 1rem;">
        <?php if(!empty($sobre['instagram'])): ?>
            <a href="<?php echo $sobre['instagram']; ?>" target="_blank" style="color: white; font-size: 1.2rem;"><i class="fa-brands fa-instagram"></i></a>
        <?php endif; ?>
        <?php if(!empty($sobre['facebook'])): ?>
            <a href="<?php echo $sobre['facebook']; ?>" target="_blank" style="color: white; font-size: 1.2rem;"><i class="fa-brands fa-facebook"></i></a>
        <?php endif; ?>
        <?php if(!empty($sobre['behance'])): ?>
            <a href="<?php echo $sobre['behance']; ?>" target="_blank" style="color: white; font-size: 1.2rem;"><i class="fa-brands fa-behance"></i></a>
        <?php endif; ?>
        <?php if(!empty($sobre['linkedin'])): ?>
            <a href="<?php echo $sobre['linkedin']; ?>" target="_blank" style="color: white; font-size: 1.2rem;"><i class="fa-brands fa-linkedin"></i></a>
        <?php endif; ?>
        <?php $wsrc = preg_replace('/\D+/', '', $sobre['whatsapp'] ?? ($sobre['telefone'] ?? '')); if(!empty($wsrc)): ?>
            <a href="https://wa.me/<?php echo $wsrc; ?>" target="_blank" style="color: #25D366; font-size: 1.2rem;"><i class="fa-brands fa-whatsapp"></i></a>
        <?php endif; ?>
    </div>
</nav>

<!-- Hero Section -->
<header class="hero">
    <div class="hero-container">
        <div class="hero-text-content">
            <span class="hero-greeting">Olá, eu sou</span>
            <h1 class="hero-title">
                <?php echo $sobre['titulo'] ?? 'Nome do Profissional'; ?>
            </h1>
            <p class="hero-description">
                <?php echo nl2br(htmlspecialchars($sobre['descricao'] ?? 'Designer Gráfico, Marketing & Soluções Digitais. Transformo ideias em resultados visuais e estratégicos.')); ?>
            </p>
            
            <div style="display: flex; gap: 0.8rem; flex-wrap: wrap; margin-bottom: 2rem;">
                <?php 
                $top_skills = array_slice($skills, 0, 4); // Show only top 4 in hero
                foreach($top_skills as $skill): 
                ?>
                    <span style="background: rgba(59, 130, 246, 0.1); color: var(--primary); padding: 5px 12px; border-radius: 15px; font-size: 0.85rem; border: 1px solid rgba(59, 130, 246, 0.2);">
                        #<?php echo $skill['nome']; ?>
                    </span>
                <?php endforeach; ?>
            </div>
            
            <div class="hero-actions">
                <a href="#projetos" class="btn btn-primary">
                    <i class="fa-solid fa-eye"></i> Ver Portfólio
                </a>
                <a href="#contato" class="btn btn-outline">
                    <i class="fa-solid fa-paper-plane"></i> Fale Comigo
                </a>
            </div>

            <div class="hero-stats">
                <div class="hero-stat-item">
                    <span class="count">+50</span>
                    <span class="label">Projetos</span>
                </div>
                <div class="hero-stat-item">
                    <span class="count">+5</span>
                    <span class="label">Anos Exp.</span>
                </div>
                <div class="hero-stat-item">
                    <span class="count">100%</span>
                    <span class="label">Satisfação</span>
                </div>
            </div>
        </div>

        <div class="hero-image-wrapper">
            <?php if(!empty($sobre['foto_perfil'])): ?>
                <div class="image-frame">
                    <img src="assets/images/<?php echo $sobre['foto_perfil']; ?>" alt="Perfil">
                </div>
            <?php else: ?>
                <div class="image-frame placeholder-frame">
                    <i class="fa-solid fa-user"></i>
                </div>
            <?php endif; ?>
            
            <!-- Floating Icons for decoration -->
            <div class="floating-icon icon-1"><i class="fa-solid fa-pen-nib"></i></div>
            <div class="floating-icon icon-2"><i class="fa-solid fa-brush"></i></div>
            <div class="floating-icon icon-3"><i class="fa-solid fa-bullhorn"></i></div>
        </div>
    </div>
</header>

<!-- Services Section -->
<section class="section services-section">
    <div class="container">
        <h2 class="section-title"><i class="fa-solid fa-briefcase"></i> O Que Faço</h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-pen-ruler"></i></div>
                <h3>Design Gráfico</h3>
                <p>Identidade visual, logotipos, branding e materiais publicitários que destacam sua marca.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fa-solid fa-bullhorn"></i></div>
                <h3>Marketing Digital</h3>
                <p>Gestão de redes sociais, tráfego pago, SEO e estratégias para alavancar suas vendas.</p>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="section" style="background: var(--bg-card); padding: 5rem 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
        <h2 class="section-title"><i class="fa-solid fa-star"></i> Habilidades</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center;">
            <?php foreach($skills as $skill): ?>
                <div class="skill-tag" style="background: rgba(255,255,255,0.03); border-color: rgba(255,255,255,0.1); padding: 0.8rem 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fa-solid fa-check" style="color: var(--primary);"></i>
                    <span style="font-weight: 600;"><?php echo $skill['nome']; ?></span>
                    <span style="background: var(--bg-dark); padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; color: var(--text-muted);"><?php echo $skill['nivel']; ?>%</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projetos" class="section" style="padding: 5rem 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
        <h2 class="section-title"><i class="fa-solid fa-palette"></i> Artes Recentes</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2.5rem;">
            <?php while($proj = $projetos->fetch()): ?>
                <div class="card project-card" style="padding: 0; background: var(--bg-card); border: 1px solid var(--border); overflow: hidden;">
                    <div class="project-thumb">
                        <?php if($proj['imagem']): ?>
                            <a href="projeto.php?id=<?php echo $proj['id']; ?>">
                                <img src="assets/images/projects/<?php echo $proj['imagem']; ?>" class="project-image-primary" loading="lazy" decoding="async">
                                <?php if(!empty($proj['imagem2'])): ?>
                                    <img src="assets/images/projects/<?php echo $proj['imagem2']; ?>" class="project-image-secondary" loading="lazy" decoding="async">
                                <?php endif; ?>
                            </a>
                        <?php else: ?>
                            <div style="aspect-ratio: 4 / 5; width: 100%; background: #334155; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                <i class="fa-regular fa-image" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Overlay on hover could go here -->
                        <div style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.7); color: white; padding: 2px 10px; border-radius: 4px; font-size: 0.75rem; border: 1px solid rgba(255,255,255,0.2);">
                            <?php echo $proj['categoria'] ?? 'Geral'; ?>
                        </div>
                    </div>
                    
                    <div style="padding: 1.5rem;">
                        <h3 style="margin-bottom: 0.5rem; color: white;">
                            <a href="projeto.php?id=<?php echo $proj['id']; ?>" style="color: white;">
                                <?php echo $proj['titulo']; ?>
                            </a>
                        </h3>
                        
                        <div style="margin-bottom: 1rem; display: flex; flex-wrap: wrap; gap: 0.5rem;">
                            <?php if($proj['tags']): ?>
                                <?php foreach(explode(',', $proj['tags']) as $tag): ?>
                                    <span style="font-size: 0.75rem; color: var(--primary); background: rgba(59, 130, 246, 0.1); padding: 2px 8px; border-radius: 4px;">
                                        <?php echo trim($tag); ?>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.6;">
                            <?php echo substr($proj['descricao'], 0, 120) . (strlen($proj['descricao']) > 120 ? '...' : ''); ?>
                        </p>
                        
                        <div style="display: flex; gap: 1rem;">
                            <?php if($proj['link_projeto']): ?>
                                <a href="<?php echo $proj['link_projeto']; ?>" target="_blank" class="btn btn-sm btn-primary" style="flex: 1;">
                                    <i class="fa-solid fa-rocket"></i> Demo
                                </a>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Clients Section -->
<section class="section" style="background: var(--bg-dark); padding: 4rem 0; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
    <div class="container">
        <h2 class="section-title" style="font-size: 2rem; margin-bottom: 2rem;"><i class="fa-solid fa-handshake"></i> Quem Confia no Meu Trabalho</h2>
        
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 3rem; align-items: center; opacity: 0.7;">
            <?php 
            $has_clients = false;
            while($cli = $clientes->fetch()): 
                $has_clients = true;
                $logo = $cli['logo'] ? "assets/images/clients/{$cli['logo']}" : "https://via.placeholder.com/150x50?text=" . urlencode($cli['nome']);
            ?>
                <a href="<?php echo $cli['website'] ?? '#'; ?>" target="_blank" title="<?php echo $cli['nome']; ?>" style="transition: 0.3s; filter: grayscale(100%);" onmouseover="this.style.filter='grayscale(0%)'; this.style.opacity='1'" onmouseout="this.style.filter='grayscale(100%)';">
                    <img src="<?php echo $logo; ?>" alt="<?php echo $cli['nome']; ?>" style="max-height: 50px; max-width: 150px; object-fit: contain;">
                </a>
            <?php endwhile; ?>
            
            <?php if(!$has_clients): ?>
                <p style="color: var(--text-muted); font-style: italic;">Adicione clientes no painel administrativo para eles aparecerem aqui.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php 
// Video section removed as per user request
?>
<!-- Contact Section -->
<section id="contato" class="section" style="background: var(--bg-card); padding: 5rem 0;">
    <div style="max-width: 600px; margin: 0 auto; padding: 0 1rem;">
        <h2 class="section-title"><i class="fa-regular fa-envelope"></i> Vamos Conversar?</h2>
        
        <div class="card" style="border: 1px solid var(--border);">
            <?php if($msg_sent): ?>
                <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid var(--success); color: var(--success); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; text-align: center;">
                    <i class="fa-solid fa-check-circle"></i> Mensagem enviada com sucesso!
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control" required style="background: rgba(0,0,0,0.2);">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required style="background: rgba(0,0,0,0.2);">
                </div>
                <div class="form-group">
                    <label class="form-label">Mensagem</label>
                    <textarea name="mensagem" class="form-control" rows="5" required style="background: rgba(0,0,0,0.2);"></textarea>
                </div>
                <button type="submit" name="send_msg" class="btn btn-primary" style="width: 100%;">
                    Enviar Mensagem <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
            
            <?php $whats = preg_replace('/\D+/', '', $sobre['whatsapp'] ?? ($sobre['telefone'] ?? '')); if(!empty($whats)): ?>
            <div style="text-align: center; margin-top: 1rem;">
                <a href="https://wa.me/<?php echo $whats; ?>" target="_blank" class="btn btn-primary" style="background: #25D366; width: 100%;">
                    <i class="fa-brands fa-whatsapp"></i> Conversar no WhatsApp
                </a>
            </div>
            <?php endif; ?>
        </div>

        <div style="text-align: center; margin-top: 3rem; color: var(--text-muted);">
            <p style="margin-bottom: 0.5rem;"><i class="fa-solid fa-envelope"></i> <?php echo $sobre['email'] ?? 'contato@dev.com'; ?></p>
            <p><i class="fa-solid fa-location-dot"></i> <?php echo $sobre['endereco'] ?? 'Remoto'; ?></p>
        </div>
    </div>
</section>


<footer style="background: #0f172a; border-top: 1px solid var(--border); padding: 2rem; text-align: center; color: var(--text-muted);">
    <p>&copy; <?php echo date('Y'); ?> Ivandro Mário — Design e Marketing.</p>
</footer>

<?php 
// Recalculate whats variable to ensure availability
$whats_raw = $sobre['whatsapp'] ?? ($sobre['telefone'] ?? '');
$whats = preg_replace('/\D+/', '', $whats_raw);

// If empty for testing purposes, we can uncomment below line or user must add in admin
// $whats = "00000000000"; 
?>

<?php if(!empty($whats)): ?>
<a href="https://wa.me/<?php echo $whats; ?>" target="_blank" class="whatsapp-float" title="Fale conosco no WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
</a>
<?php else: ?>
<!-- Fallback visible button for Admin/Setup instructions -->
<?php if(isset($_SESSION['admin']) || true): // Always show for now to ensure visibility ?>
<a href="admin/sobre.php" class="whatsapp-float" style="background: #ccc; cursor: help;" title="Clique para configurar seu WhatsApp no Painel">
    <i class="fa-solid fa-question"></i>
</a>
<?php endif; ?>
<?php endif; ?>

<style>
.whatsapp-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #25D366;
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    z-index: 1000;
    transition: all 0.3s ease;
    text-decoration: none;
}
.whatsapp-float:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 14px rgba(0,0,0,0.4);
    background: #20bd5a;
    color: white;
}
</style>

</body>
</html>
