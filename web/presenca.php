<?php
require_once("../class/Presenca.php");

$presenca = new Presenca();
$lista = $presenca->getAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Presenças</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Presenças</h2>
    <a href="presencaAdd.php">Adicionar Nova Presença</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Estudante</th>
            <th>Data</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
        <?php if($lista): foreach($lista as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['nome'] ?></td>
            <td><?= $p['data'] ?></td>
            <td><?= $p['status'] ?></td>
            <td>
                <a href="presencaEdit.php?id=<?= $p['id'] ?>">Editar</a> |
                <a href="presenca.php?del=<?= $p['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; endif; ?>
    </table>

<?php
// Exclusão
if(isset($_GET['del'])) {
    $presenca->delete($_GET['del']);
    header("Location: presenca.php");
    exit;
}
?>
</body>
</html>
