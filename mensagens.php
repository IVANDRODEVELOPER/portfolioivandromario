<?php
include 'header.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM mensagens WHERE id = ?")->execute([$id]);
    echo "<script>window.location='mensagens.php';</script>";
}
?>

<div class="card">
    <h3>Mensagens Recebidas</h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Mensagem</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM mensagens ORDER BY data_envio DESC");
                
                while ($row = $stmt->fetch()) {
                    $data = date('d/m/Y H:i', strtotime($row['data_envio']));
                    echo "<tr>
                        <td>{$data}</td>
                        <td>{$row['nome']}</td>
                        <td>{$row['email']}</td>
                        <td>" . nl2br(htmlspecialchars($row['mensagem'])) . "</td>
                        <td>
                            <a href='mailto:{$row['email']}' class='btn btn-sm btn-primary' title='Responder'><i class='fa-solid fa-reply'></i></a>
                            <a href='?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Excluir?\")' title='Excluir'><i class='fa-solid fa-trash'></i></a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>