<?php

require_once("DBController.php");

class Presenca extends DBController {

    function getAll() {
        $sql = "SELECT presenca.*, estudante.nome 
                FROM presenca 
                JOIN estudante ON estudante.id = presenca.estudante_id
                ORDER BY presenca.data DESC";
        return $this->runQuery($sql);
    }

    function getById($id) {
        $sql = "SELECT * FROM presenca WHERE id = $id LIMIT 1";
        $result = $this->runQuery($sql);
        return $result ? $result[0] : null;
    }

    function add($estudante_id, $data, $status) {
        $sql = "INSERT INTO presenca (estudante_id, data, status) VALUES ($estudante_id, '$data', '$status')";
        return $this->executeQuery($sql);
    }

    function update($id, $estudante_id, $data, $status) {
        $sql = "UPDATE presenca SET estudante_id=$estudante_id, data='$data', status='$status' WHERE id=$id";
        return $this->executeQuery($sql);
    }

    function delete($id) {
        $sql = "DELETE FROM presenca WHERE id=$id";
        return $this->executeQuery($sql);
    }
}
