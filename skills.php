<?php
include 'header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM skills WHERE id = ?")->execute([$id]);
    echo "<script>window.location='skills.php';</script>";
}

// Handle Add
if (isset($_POST['add'])) {
    $nome = $_POST['nome'];
    $nivel = (int)$_POST['nivel'];
    $tipo = $_POST['tipo'];
    
    $stmt = $pdo->prepare("INSERT INTO skills (nome, nivel, tipo) VALUES (?, ?, ?)");
    $stmt->execute([$nome, $nivel, $tipo]);
    echo "<script>window.location='skills.php';</script>";
}
?>

<div class="card">
    <h3>Adicionar Habilidade</h3>
    <form method="POST">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Nome da Habilidade</label>
                <input type="text" name="nome" class="form-control" required placeholder="Ex: Photoshop, Illustrator, Copywriting, Tráfego Pago">
            </div>
            <div class="form-group">
                <label class="form-label">Nível (0-100)</label>
                <input type="number" name="nivel" class="form-control" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label class="form-label">Categoria</label>
                <select name="tipo" class="form-control">
                    <option value="Design Gráfico">Design Gráfico</option>
                    <option value="Marketing Digital">Marketing Digital</option>
                    <option value="Social Media">Social Media</option>
                    <option value="Ferramentas">Ferramentas</option>
                </select>
            </div>
        </div>
        <button type="submit" name="add" class="btn btn-primary">Adicionar</button>
    </form>
</div>

<div class="card">
    <h3>Minhas Habilidades</h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Skill</th>
                    <th>Nível</th>
                    <th>Categoria</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM skills ORDER BY tipo, nivel DESC");
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                        <td>{$row['nome']}</td>
                        <td>
                            <div style='background:#e2e8f0; border-radius:4px; height:10px; width:100px; overflow:hidden;'>
                                <div style='background:var(--primary); width:{$row['nivel']}%; height:100%;'></div>
                            </div>
                            <small>{$row['nivel']}%</small>
                        </td>
                        <td>{$row['tipo']}</td>
                        <td>
                            <a href='?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Excluir?\")'>Excluir</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
