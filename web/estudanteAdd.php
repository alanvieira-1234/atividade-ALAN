<?php
require_once("../class/EstudanteEdit.php");

$estudante = new Estudante();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $matricula = $_POST['matricula'];
    $turma = $_POST['turma'];
    
    $estudante->add($nome, $matricula, $turma);
    header("Location: estudante.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Estudante</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Adicionar Estudante</h2>
    <form method="post" action="">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>
        
        <label>Matrícula:</label><br>
        <input type="text" name="matricula" required><br><br>
        
        <label>Turma:</label><br>
        <input type="text" name="turma" required><br><br>
        
        <button type="submit">Adicionar</button>
    </form>
    <br>
    <a href="estudante.php">Voltar</a>
</body>
</html>
