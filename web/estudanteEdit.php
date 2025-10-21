<?php
require_once("../class/EstudanteEdit.php");

$estudante = new Estudante();

if(!isset($_GET['id'])) {
    header("Location: estudante.php");
    exit;
}

$id = $_GET['id'];
$est = $estudante->getById($id);

if(!$est) {
    echo "Estudante não encontrado!";
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $matricula = $_POST['matricula'];
    $turma = $_POST['turma'];
    
    $estudante->update($id, $nome, $matricula, $turma);
    header("Location: estudante.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Estudante</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Editar Estudante</h2>
    <form method="post" action="">
        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?= $est['nome'] ?>" required><br><br>
        
        <label>Matrícula:</label><br>
        <input type="text" name="matricula" value="<?= $est['matricula'] ?>" required><br><br>
        
        <label>Turma:</label><br>
        <input type="text" name="turma" value="<?= $est['turma'] ?>" required><br><br>
        
        <button type="submit">Atualizar</button>
    </form>
    <br>
    <a href="estudante.php">Voltar</a>
</body>
</html>
