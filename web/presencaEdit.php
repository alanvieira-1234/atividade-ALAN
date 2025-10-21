<?php
require_once("../class/Presenca.php");
require_once("../class/EstudanteEdit.php");

$presenca = new Presenca();
$estudante = new Estudante();
$listaEstudantes = $estudante->getAll();

if(!isset($_GET['id'])) {
    header("Location: presenca.php");
    exit;
}

$id = $_GET['id'];
$p = $presenca->getById($id);

if(!$p) {
    echo "Presença não encontrada!";
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $estudante_id = $_POST['estudante_id'];
    $data = $_POST['data'];
    $status = $_POST['status'];
    
    $presenca->update($id, $estudante_id, $data, $status);
    header("Location: presenca.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Presença</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Editar Presença</h2>
    <form method="post" action="">
        <label>Estudante:</label><br>
        <select name="estudante_id" required>
            <?php foreach($listaEstudantes as $est): ?>
                <option value="<?= $est['id'] ?>" <?= $est['id'] == $p['estudante_id'] ? 'selected' : '' ?>>
                    <?= $est['nome'] ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        
        <label>Data:</label><br>
        <input type="date" name="data" value="<?= $p['data'] ?>" required><br><br>
        
        <label>Status:</label><br>
        <select name="status" required>
            <option value="Presente" <?= $p['status']=='Presente' ? 'selected' : '' ?>>Presente</option>
            <option value="Ausente" <?= $p['status']=='Ausente' ? 'selected' : '' ?>>Ausente</option>
        </select><br><br>
        
        <button type="submit">Atualizar</button>
    </form>
    <br>
    <a href="presenca.php">Voltar</a>
</body>
</html>
