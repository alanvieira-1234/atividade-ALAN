<?php
require_once("../class/Presenca.php");
require_once("../class/EstudanteEdit.php");

$presenca = new Presenca();
$estudante = new Estudante();
$listaEstudantes = $estudante->getAll();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $estudante_id = $_POST['estudante_id'];
    $data = $_POST['data'];
    $status = $_POST['status'];
    
    $presenca->add($estudante_id, $data, $status);
    header("Location: presenca.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Presença</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Adicionar Presença</h2>
    <form method="post" action="">
        <label>Estudante:</label><br>
        <select name="estudante_id" required>
            <option value="">Selecione...</option>
            <?php foreach($listaEstudantes as $est): ?>
                <option value="<?= $est['id'] ?>"><?= $est['nome'] ?></option>
            <?php endforeach; ?>
        </select><br><br>
        
        <label>Data:</label><br>
        <input type="date" name="data" required><br><br>
        
        <label>Status:</label><br>
        <select name="status" required>
            <option value="Presente">Presente</option>
            <option value="Ausente">Ausente</option>
        </select><br><br>
        
        <button type="submit">Adicionar</button>
    </form>
    <br>
    <a href="presenca.php">Voltar</a>
</body>
</html>
