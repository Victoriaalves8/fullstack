
<?php
$stmt = $pdo->prepare("SELECT * FROM usuarios");
$stmt->execute();
$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
$registro = count($resultado);
?>

<a href="dashboard.php?pagina=2">Novo Cadastro</a>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>NOME</th>
            <th>EMAIL</th>
            <th>CONTATO</th>
            <th></th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($resultado as $row): ?>
            <tr>
                <td><?= $row['id_usu'] ?></td>
                <td><?= $row['nome'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['contato'] ?></td>
                <td>
                    <a href="dashboard.php?pagina=3&id=<?= $row['id_usu'] ?>">
                        <img class="acao" src="icon/draw.png"/>
                    </a>
                    <a href="dashboard.php?pagina=4&id=<?= $row['id_usu'] ?>"
                        onclick="return confirm('Tem certeza que deseja excluir este item?');">
                    <img class="acao" src="icon/trash.png"/>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>

    <tfoot>
        <tr>
            <td colspan="4" style="text-align:right;">
                Total de registros
            </td>
            <td><?= count($resultado) ?></td>
        </tr>
    </tfoot>
</table>
