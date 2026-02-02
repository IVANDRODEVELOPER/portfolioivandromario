<?php
include 'header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT logo FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    $logo = $stmt->fetchColumn();
    
    if ($logo && file_exists("../assets/images/clients/$logo")) {
        unlink("../assets/images/clients/$logo");
    }
    
    $pdo->prepare("DELETE FROM clientes WHERE id = ?")->execute([$id]);
    echo "<script>window.location='clientes.php';</script>";
}

// Handle Add
if (isset($_POST['add'])) {
    $nome = $_POST['nome'];
    $website = $_POST['website'];
    
    $logo = '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $logo = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['logo']['tmp_name'], "../assets/images/clients/" . $logo);
    }

    $sql = "INSERT INTO clientes (nome, logo, website) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $logo, $website]);
    echo "<script>window.location='clientes.php';</script>";
}
?>

<div class="page-header">
    <h2>Clientes & Parceiros</h2>
</div>

<div class="card">
    <h3><i class="fa-solid fa-circle-plus"></i> Novo Cliente</h3>
    <form method="POST" enctype="multipart/form-data" style="margin-top: 1.5rem;">
        <div class="form-group">
            <label class="form-label">Nome da Empresa/Cliente</label>
            <input type="text" name="nome" class="form-control" required placeholder="Ex: Tech Solutions">
        </div>
        
        <div class="form-group">
            <label class="form-label">Logo</label>
            <div style="background: var(--bg-input); padding: 1rem; border: 1px dashed var(--border); border-radius: 0.5rem; text-align: center;">
                <input type="file" name="logo" id="file-upload" class="form-control" accept="image/*" style="display: none;" required>
                <label for="file-upload" style="cursor: pointer; color: var(--primary);">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size: 2rem; margin-bottom: 0.5rem;"></i><br>
                    Clique para selecionar o logo
                </label>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label"><i class="fa-solid fa-link"></i> Website (Opcional)</label>
            <input type="url" name="website" class="form-control" placeholder="https://...">
        </div>
        
        <button type="submit" name="add" class="btn btn-primary">
            <i class="fa-solid fa-save"></i> Salvar Cliente
        </button>
    </form>
</div>

<div class="card">
    <h3><i class="fa-solid fa-building"></i> Clientes Cadastrados</h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th width="80">Logo</th>
                    <th>Nome</th>
                    <th>Website</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM clientes ORDER BY id DESC");
                while ($row = $stmt->fetch()) {
                    $logo = $row['logo'] ? "../assets/images/clients/{$row['logo']}" : "https://via.placeholder.com/100";
                    echo "<tr>
                        <td><img src='$logo' width='60' height='60' style='object-fit: contain; background: white; border-radius: 4px; border: 1px solid var(--border); padding: 5px;'></td>
                        <td>
                            <div style='font-weight: bold;'>{$row['nome']}</div>
                        </td>
                        <td>
                            <a href='{$row['website']}' target='_blank' style='color: var(--primary);'>{$row['website']}</a>
                        </td>
                        <td>
                            <div style='display: flex; gap: 0.5rem;'>
                                <a href='?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Tem certeza que deseja remover este cliente?\")'>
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