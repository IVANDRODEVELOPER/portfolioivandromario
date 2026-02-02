<?php
include 'header.php';

if (!isset($_GET['id'])) {
    header('Location: projetos.php');
    exit;
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM projetos WHERE id = ?");
$stmt->execute([$id]);
$projeto = $stmt->fetch();

if (!$projeto) {
    echo "Projeto não encontrado.";
    include 'footer.php';
    exit;
}

if (isset($_POST['update'])) {
    $titulo = $_POST['titulo'];
    $categoria = $_POST['categoria'];
    $descricao = $_POST['descricao'];
    $link_projeto = $_POST['link_projeto'];
    $link_repo = $_POST['link_repo'] ?? $projeto['link_repo'];
    $tags = $_POST['tags'];
    
    $imagem = $projeto['imagem'];
    $imagem2 = $projeto['imagem2'] ?? '';
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        // Delete old image
        if ($imagem && file_exists("../assets/images/projects/$imagem")) {
            unlink("../assets/images/projects/$imagem");
        }
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $imagem = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../assets/images/projects/" . $imagem);
    }
    if (isset($_FILES['imagem2']) && $_FILES['imagem2']['error'] == 0) {
        if ($imagem2 && file_exists("../assets/images/projects/$imagem2")) {
            unlink("../assets/images/projects/$imagem2");
        }
        $ext2 = pathinfo($_FILES['imagem2']['name'], PATHINFO_EXTENSION);
        $imagem2 = uniqid() . "." . $ext2;
        move_uploaded_file($_FILES['imagem2']['tmp_name'], "../assets/images/projects/" . $imagem2);
    }

    $sql = "UPDATE projetos SET titulo=?, categoria=?, descricao=?, imagem=?, imagem2=?, link_projeto=?, link_repo=?, tags=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $categoria, $descricao, $imagem, $imagem2, $link_projeto, $link_repo, $tags, $id]);
    echo "<script>window.location='projetos.php';</script>";
}
?>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h3>Editar Arte</h3>
        <a href="projetos.php" class="btn btn-sm btn-danger">Cancelar</a>
    </div>
    
    <form method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" value="<?php echo htmlspecialchars($projeto['titulo']); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Categoria</label>
                <select name="categoria" class="form-control" required>
                    <?php 
                    $cats = ['Design' => 'Design Gráfico', 'Marketing' => 'Marketing Digital', 'Social Media' => 'Social Media'];
                    foreach($cats as $val => $label) {
                        $selected = ($projeto['categoria'] ?? '') == $val ? 'selected' : '';
                        echo "<option value='$val' $selected>$label</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="4" required><?php echo htmlspecialchars($projeto['descricao']); ?></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Imagem Atual</label>
            <?php if($projeto['imagem']): ?>
                <img src="../assets/images/projects/<?php echo $projeto['imagem']; ?>" width="100" style="display:block; margin-bottom:0.5rem; border-radius:4px;">
            <?php endif; ?>
            <input type="file" name="imagem" class="form-control" accept="image/*">
        </div>
        <div class="form-group">
            <label class="form-label">Imagem Secundária (Opcional)</label>
            <?php if(!empty($projeto['imagem2'])): ?>
                <img src="../assets/images/projects/<?php echo $projeto['imagem2']; ?>" width="100" style="display:block; margin-bottom:0.5rem; border-radius:4px;">
            <?php endif; ?>
            <input type="file" name="imagem2" class="form-control" accept="image/*">
        </div>
        <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Link do Projeto (URL)</label>
                <input type="url" name="link_projeto" class="form-control" value="<?php echo htmlspecialchars($projeto['link_projeto']); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Tags (separadas por vírgula)</label>
            <input type="text" name="tags" class="form-control" value="<?php echo htmlspecialchars($projeto['tags']); ?>">
        </div>
        <button type="submit" name="update" class="btn btn-primary">Atualizar Projeto</button>
    </form>
</div>

<?php include 'footer.php'; ?>
