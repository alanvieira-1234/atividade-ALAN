
<?php
require_once("../class/EstudanteEdit.php");

$estudante = new Estudante();
$lista = $estudante->getAll();  
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Estudantes</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Estudantes</h2>
    <a href="estudanteAdd.php">Adicionar Novo Estudante</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Matrícula</th>
            <th>Turma</th>
            <th>Ações</th>
        </tr>
        <?php if($lista): foreach($lista as $est): ?>
        <tr>
            <td><?= $est['id'] ?></td>
            <td><?= $est['nome'] ?></td>
            <td><?= $est['matricula'] ?></td>
            <td><?= $est['turma'] ?></td>
            <td>
                <a href="estudanteEdit.php?id=<?= $est['id'] ?>">Editar</a> |
                <a href="estudante.php?del=<?= $est['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; endif; ?>
    </table>

<?php
// Exclusão
if(isset($_GET['del'])) {
    $estudante->delete($_GET['del']);
    header("Location: estudante.php");
    exit;
}
?>
</body>
</html>
