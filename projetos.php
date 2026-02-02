<?php
include 'header.php';

// Ensure optional second image column exists
try { $pdo->query("SELECT imagem2 FROM projetos LIMIT 1"); } catch (PDOException $e) { $pdo->exec("ALTER TABLE projetos ADD COLUMN imagem2 VARCHAR(255) AFTER imagem"); }

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT imagem FROM projetos WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    
    if ($img && file_exists("../assets/images/projects/$img")) {
        unlink("../assets/images/projects/$img");
    }
    
    $pdo->prepare("DELETE FROM projetos WHERE id = ?")->execute([$id]);
    echo "<script>window.location='projetos.php';</script>";
}

// Handle Add
if (isset($_POST['add'])) {
    $titulo = $_POST['titulo'];
    $categoria = $_POST['categoria'];
    $descricao = $_POST['descricao'];
    $link_projeto = $_POST['link_projeto'];
    $link_repo = $_POST['link_repo'] ?? '';
    $tags = $_POST['tags'];
    
    $imagem = '';
    $imagem2 = '';
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $imagem = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../assets/images/projects/" . $imagem);
    }
    if (isset($_FILES['imagem2']) && $_FILES['imagem2']['error'] == 0) {
        $ext2 = pathinfo($_FILES['imagem2']['name'], PATHINFO_EXTENSION);
        $imagem2 = uniqid() . "." . $ext2;
        move_uploaded_file($_FILES['imagem2']['tmp_name'], "../assets/images/projects/" . $imagem2);
    }

    $sql = "INSERT INTO projetos (titulo, categoria, descricao, imagem, imagem2, link_projeto, link_repo, tags) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $categoria, $descricao, $imagem, $imagem2, $link_projeto, $link_repo, $tags]);
    echo "<script>window.location='projetos.php';</script>";
}
?>

<div class="page-header">
    <h2>Minhas Artes</h2>
</div>

<div class="card">
    <h3><i class="fa-solid fa-circle-plus"></i> Nova Arte</h3>
    <form method="POST" enctype="multipart/form-data" style="margin-top: 1.5rem;">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Título do Projeto</label>
                <input type="text" name="titulo" class="form-control" required placeholder="Ex: Identidade Visual XYZ">
            </div>
            <div class="form-group">
                <label class="form-label">Categoria</label>
                <select name="categoria" class="form-control" required>
                    <option value="Design">Design Gráfico</option>
                    <option value="Marketing">Marketing Digital</option>
                    <option value="Social Media">Social Media</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="4" required placeholder="Fale sobre a arte, conceito e objetivo."></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">Imagem Principal</label>
            <div style="background: var(--bg-input); padding: 1rem; border: 1px dashed var(--border); border-radius: 0.5rem; text-align: center;">
                <input type="file" name="imagem" id="file-upload" class="form-control" accept="image/*" style="display: none;">
                <label for="file-upload" style="cursor: pointer; color: var(--primary);">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size: 2rem; margin-bottom: 0.5rem;"></i><br>
                    Clique para selecionar uma imagem
                </label>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Imagem Secundária (Opcional)</label>
            <div style="background: var(--bg-input); padding: 1rem; border: 1px dashed var(--border); border-radius: 0.5rem; text-align: center;">
                <input type="file" name="imagem2" id="file-upload-2" class="form-control" accept="image/*" style="display: none;">
                <label for="file-upload-2" style="cursor: pointer; color: var(--primary);">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size: 2rem; margin-bottom: 0.5rem;"></i><br>
                    Clique para selecionar a segunda imagem
                </label>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label"><i class="fa-solid fa-link"></i> Link do Projeto</label>
                <input type="url" name="link_projeto" class="form-control" placeholder="https://...">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label"><i class="fa-solid fa-tags"></i> Tags</label>
            <input type="text" name="tags" class="form-control" placeholder="HTML, CSS, PHP, MySQL">
        </div>
        
        <button type="submit" name="add" class="btn btn-primary">
            <i class="fa-solid fa-save"></i> Salvar Arte
        </button>
    </form>
</div>

<div class="card">
    <h3><i class="fa-solid fa-list"></i> Artes Publicadas</h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th width="80">Capa</th>
                    <th>Informações</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM projetos ORDER BY id DESC");
                while ($row = $stmt->fetch()) {
                    $img = $row['imagem'] ? "../assets/images/projects/{$row['imagem']}" : "https://via.placeholder.com/100";
                    $img2 = $row['imagem2'] ? "../assets/images/projects/{$row['imagem2']}" : "";
                    echo "<tr>
                        <td>
                            <img src='$img' width='60' height='40' style='object-fit: cover; border-radius: 4px; border: 1px solid var(--border);'>
                            ".($img2 ? "<img src='$img2' width='60' height='40' style='object-fit: cover; border-radius: 4px; border: 1px solid var(--border); margin-left:6px;'>" : "")."
                        </td>
                        <td>
                            <div style='font-weight: bold;'>{$row['titulo']}</div>
                            <div style='font-size: 0.8rem; background: var(--bg-input); display: inline-block; padding: 2px 8px; border-radius: 4px; margin-top: 4px;'>{$row['categoria']}</div>
                            <small style='color: var(--text-muted); display: block;'>{$row['tags']}</small>
                        </td>
                        <td>
                            <div style='display: flex; gap: 0.5rem;'>
                                <a href='editar_projeto.php?id={$row['id']}' class='btn btn-sm' style='background: var(--bg-input); color: white;'>
                                    <i class='fa-solid fa-pen'></i>
                                </a>
                                <a href='?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Tem certeza que deseja remover este projeto?\")'>
                                    <i class='fa-solid fa-trash'></i>
                                </a>
                            </div>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
