<?php
include 'header.php';

// Ensure new social fields exist
try { $pdo->query("SELECT instagram FROM sobre LIMIT 1"); } catch (PDOException $e) { $pdo->exec("ALTER TABLE sobre ADD COLUMN instagram VARCHAR(255)"); }
try { $pdo->query("SELECT facebook FROM sobre LIMIT 1"); } catch (PDOException $e) { $pdo->exec("ALTER TABLE sobre ADD COLUMN facebook VARCHAR(255)"); }
try { $pdo->query("SELECT behance FROM sobre LIMIT 1"); } catch (PDOException $e) { $pdo->exec("ALTER TABLE sobre ADD COLUMN behance VARCHAR(255)"); }
try { $pdo->query("SELECT whatsapp FROM sobre LIMIT 1"); } catch (PDOException $e) { $pdo->exec("ALTER TABLE sobre ADD COLUMN whatsapp VARCHAR(255)"); }
// Ensure record exists
$stmt = $pdo->query("SELECT * FROM sobre WHERE id = 1");
$sobre = $stmt->fetch();

if (!$sobre) {
    $pdo->query("INSERT INTO sobre (id) VALUES (1)");
    $sobre = [];
}

if (isset($_POST['update'])) {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $whatsapp = $_POST['whatsapp'];
    $linkedin = $_POST['linkedin'];
    $instagram = $_POST['instagram'];
    $facebook = $_POST['facebook'];
    $behance = $_POST['behance'];
    $endereco = $_POST['endereco'];
    
    $foto = $sobre['foto_perfil'] ?? '';
    
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        if ($foto && file_exists("../assets/images/$foto")) {
            unlink("../assets/images/$foto");
        }
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = "profile_" . uniqid() . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/images/" . $foto);
    }

    $sql = "UPDATE sobre SET titulo=?, descricao=?, foto_perfil=?, email=?, telefone=?, whatsapp=?, linkedin=?, instagram=?, facebook=?, behance=?, endereco=? WHERE id=1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $descricao, $foto, $email, $telefone, $whatsapp, $linkedin, $instagram, $facebook, $behance, $endereco]);
    
    echo "<script>window.location='sobre.php';</script>";
}
?>

<div class="card">
    <h3>Editar Informações Pessoais</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label class="form-label">Foto de Perfil</label>
            <?php if(!empty($sobre['foto_perfil'])): ?>
                <img src="../assets/images/<?php echo $sobre['foto_perfil']; ?>" width="100" style="border-radius:50%; margin-bottom:1rem; display:block;">
            <?php endif; ?>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label class="form-label">Título Principal</label>
            <input type="text" name="titulo" class="form-control" value="<?php echo htmlspecialchars($sobre['titulo']??''); ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Sobre Mim (Descrição)</label>
            <textarea name="descricao" class="form-control" rows="5"><?php echo htmlspecialchars($sobre['descricao']??''); ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($sobre['email']??''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Telefone</label>
                <input type="text" name="telefone" class="form-control" value="<?php echo htmlspecialchars($sobre['telefone']??''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">WhatsApp (Número com DDD)</label>
                <input type="text" name="whatsapp" class="form-control" value="<?php echo htmlspecialchars($sobre['whatsapp']??''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">LinkedIn (URL)</label>
                <input type="url" name="linkedin" class="form-control" value="<?php echo htmlspecialchars($sobre['linkedin']??''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Instagram (URL)</label>
                <input type="url" name="instagram" class="form-control" value="<?php echo htmlspecialchars($sobre['instagram']??''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Facebook (URL)</label>
                <input type="url" name="facebook" class="form-control" value="<?php echo htmlspecialchars($sobre['facebook']??''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Behance (URL)</label>
                <input type="url" name="behance" class="form-control" value="<?php echo htmlspecialchars($sobre['behance']??''); ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Endereço</label>
            <input type="text" name="endereco" class="form-control" value="<?php echo htmlspecialchars($sobre['endereco']??''); ?>">
        </div>

        <button type="submit" name="update" class="btn btn-primary">Salvar Alterações</button>
    </form>
</div>

<?php include 'footer.php'; ?>
