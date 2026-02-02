<?php
include 'config/conexao.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM projetos WHERE id = ?");
$stmt->execute([$id]);
$proj = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$proj) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($proj['titulo']); ?> | Arte</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav style="position: absolute; width: 100%; padding: 1.5rem; display: flex; justify-content: flex-end; align-items: center; z-index: 10;">
    <a href="index.php" style="color: var(--text-muted); font-size: 0.95rem;"><i class="fa-solid fa-arrow-left"></i> Voltar</a>
</nav>

<section class="section" style="padding-top: 6rem;">
    <div class="container">
        <div class="card" style="padding: 0;">
            <div class="art-viewer">
                <div class="art-stage">
                    <?php if(!empty($proj['imagem'])): ?>
                        <img id="artImage" src="assets/images/projects/<?php echo $proj['imagem']; ?>" class="art-image">
                        <button class="art-prev"><i class="fa-solid fa-chevron-left"></i></button>
                        <button class="art-next"><i class="fa-solid fa-chevron-right"></i></button>
                    <?php else: ?>
                        <div style="height: 60vh; background: #334155; display: flex; align-items: center; justify-content: center; color: #94a3b8; width: 100%;">
                            <i class="fa-regular fa-image" style="font-size: 3rem;"></i>
                        </div>
                    <?php endif; ?>
                    <div style="position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.6); color: white; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; border: 1px solid rgba(255,255,255,0.15);">
                        <?php echo htmlspecialchars($proj['categoria'] ?? 'Arte'); ?>
                    </div>
                </div>
                <?php if(!empty($proj['imagem2'])): ?>
                    <div class="art-thumbs">
                        <img src="assets/images/projects/<?php echo $proj['imagem']; ?>" class="art-thumb" data-src="assets/images/projects/<?php echo $proj['imagem']; ?>">
                        <img src="assets/images/projects/<?php echo $proj['imagem2']; ?>" class="art-thumb" data-src="assets/images/projects/<?php echo $proj['imagem2']; ?>">
                    </div>
                <?php endif; ?>
            </div>
            <div style="padding: 1.5rem 1.5rem 2rem;">
                <h2 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($proj['titulo']); ?></h2>
                <p style="color: var(--text-muted); font-size: 1rem; line-height: 1.8; margin-bottom: 1.2rem;">
                    <?php echo nl2br(htmlspecialchars($proj['descricao'])); ?>
                </p>
                <div style="display:flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.5rem;">
                    <?php if(!empty($proj['tags'])): ?>
                        <?php foreach(explode(',', $proj['tags']) as $tag): ?>
                            <span style="font-size: 0.8rem; color: var(--primary); background: rgba(59,130,246,0.12); padding: 4px 10px; border-radius: 12px; border: 1px solid rgba(59,130,246,0.2);">
                                <?php echo htmlspecialchars(trim($tag)); ?>
                            </span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <?php if(!empty($proj['link_projeto'])): ?>
                        <a href="<?php echo htmlspecialchars($proj['link_projeto']); ?>" target="_blank" class="btn btn-primary">
                            <i class="fa-solid fa-rocket"></i> Ver Projeto
                        </a>
                    <?php endif; ?>
                    <a href="index.php#projetos" class="btn" style="background: var(--bg-input); color: white;">
                        <i class="fa-solid fa-grid-2"></i> Ver todas as Artes
                    </a>
                </div>
            </div>
        </div>
    </div>
    </section>
    <script>
    (function(){
        var img = document.getElementById('artImage');
        if(!img) return;
        var sources = ["assets/images/projects/<?php echo $proj['imagem']; ?>"];
        <?php if(!empty($proj['imagem2'])): ?>
        sources.push("assets/images/projects/<?php echo $proj['imagem2']; ?>");
        <?php endif; ?>
        var idx = 0, scale = 1, tx = 0, ty = 0, down = false, sx = 0, sy = 0;
        function apply(){ img.style.transform = "translate("+tx+"px,"+ty+"px) scale("+scale+")"; }
        function reset(){ scale = 1; tx = 0; ty = 0; apply(); }
        function show(i){ idx = (i + sources.length) % sources.length; img.src = sources[idx]; reset(); }
        var prev = document.querySelector('.art-prev');
        var next = document.querySelector('.art-next');
        if(prev) prev.addEventListener('click', function(){ show(idx - 1); });
        if(next) next.addEventListener('click', function(){ show(idx + 1); });
        document.querySelectorAll('.art-thumb').forEach(function(t){
            t.addEventListener('click', function(){ var s = this.getAttribute('data-src'); var i = sources.indexOf(s); if(i>=0) show(i); });
        });
        img.addEventListener('wheel', function(e){ e.preventDefault(); var d = e.deltaY > 0 ? -0.15 : 0.15; scale = Math.max(1, Math.min(4, scale + d)); apply(); });
        img.addEventListener('mousedown', function(e){ down = true; img.style.cursor = 'grabbing'; sx = e.clientX; sy = e.clientY; });
        window.addEventListener('mouseup', function(){ down = false; img.style.cursor = 'grab'; });
        window.addEventListener('mousemove', function(e){ if(!down) return; tx += (e.clientX - sx); ty += (e.clientY - sy); sx = e.clientX; sy = e.clientY; apply(); });
    })();
    </script>

<footer style="background: #0f172a; border-top: 1px solid var(--border); padding: 2rem; text-align: center; color: var(--text-muted);">
    <p>&copy; <?php echo date('Y'); ?> Portfólio. </p>
</footer>

</body>
</html>
