<?php

require_once("DBController.php");

class Estudante extends DBController {

    function getAll() {
        $sql = "SELECT * FROM estudante ORDER BY id DESC";
        return $this->runQuery($sql);
    }

    function getById($id) {
        $sql = "SELECT * FROM estudante WHERE id = $id LIMIT 1";
        $result = $this->runQuery($sql);
        return $result ? $result[0] : null;
    }

    function add($nome, $matricula, $turma) {
        $sql = "INSERT INTO estudante (nome, matricula, turma) VALUES ('$nome', '$matricula', '$turma')";
        return $this->executeQuery($sql);
    }

    function update($id, $nome, $matricula, $turma) {
        $sql = "UPDATE estudante SET nome='$nome', matricula='$matricula', turma='$turma' WHERE id=$id";
        return $this->executeQuery($sql);
    }

    function delete($id) {
        $sql = "DELETE FROM estudante WHERE id=$id";
        return $this->executeQuery($sql);
    }
}
