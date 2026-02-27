<?php

include '../Apoio/Database.php';

class ControlaComputador
{
    private $tabela2 = 'computadores';
    private $db;
    private $connection;

    public function __construct()
    {
        $this->db = new Database();
        $this->connection = $this->db->getConnection();
    }

    public function salvarComputa(Computadores $computadores){
        try {
            $sql = "INSERT INTO $this->tabela2 (nomecomputador, descricaocomputador, precocomputador) VALUES (?, ?, ?)";
            $stmt = $this->connection->prepare($sql);

            $stmt->execute([$computadores->getNomecomputador(), $computadores->getDescricaocomputador(), $computadores->getPrecocomputador()]);

            $this->db->closeConnection();
        } catch (\Exception $e) {
            throw new \Exception("Error to insert user: " . $e->getMessage());
        }
    }
    public function listarComputa()
    {
        try {
            $sql = "SELECT * FROM $this->tabela2";
            $stmt = $this->connection->query($sql);
            $computadores = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $this->db->closeConnection();
            return $computadores;
        } catch (\Exception $e) {
            throw new \Exception("Erro ao listar Computadores: " . $e->getMessage());
        }
    }
    public function excluirComputa($idcomputador)
    {
        try {
            $sql = "DELETE FROM $this->tabela2 WHERE idcomputador = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([$idcomputador]);
            $this->db->closeConnection();
        } catch (\Exception $e) {
            throw new \Exception("Erro ao excluir Computador: " . $e->getMessage());
        }
    }
    public function buscarPorIdComputa($idcomputador)
    {
        try {
            $sql = "SELECT * FROM $this->tabela2 WHERE idcomputador = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([$idcomputador]);
            $computadores = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->db->closeConnection();
            return $computadores;
        } catch (\Exception $e) {
            throw new \Exception("Erro ao buscar Computador: " . $e->getMessage());
        }
    }
    public function atualizarComputa(Computadores $computadores)
    {
        try {
            $sql = "UPDATE $this->tabela2 SET nomecomputador = ?, descricaocomputador = ?, precocomputador = ? WHERE idcomputador = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([
                $computadores->getNomecomputador(),
                $computadores->getDescricaocomputador(),
                $computadores->getPrecocomputador(),
                $computadores->getIdcomputador()
            ]);
            $this->db->closeConnection();
        } catch (\Exception $e) {
            throw new \Exception("Erro ao atualizar Computador: " . $e->getMessage());
        }
    }
}
