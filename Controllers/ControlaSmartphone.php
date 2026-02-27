<?php

include '../Apoio/Database.php';

class ControlaSmartphones
{
    private $tabela = 'smartphones';
    private $db;
    private $connection;

    public function __construct()
    {
        $this->db = new Database();
        $this->connection = $this->db->getConnection();
    }
    public function salvar(Smartphones $smartphones): bool{
        try {
            $sql = "INSERT INTO $this->tabela (nomesmartphone, descricaosmartphone, precosmartphone) VALUES (?, ?, ?)";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([$smartphones->getNomesmartphone(), $smartphones->getDescricaosmartphone(), $smartphones->getPrecosmartphone()]);
            return true;
            $this->db->closeConnection();
        } catch (\Exception $e) {
            throw new \Exception("Error to insert user: " . $e->getMessage());
        }
    }
    public function listar()
    {
        try {
            $sql = "SELECT * FROM $this->tabela";
            $stmt = $this->connection->query($sql);
            $smartphones = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $this->db->closeConnection();
            return $smartphones;
        } catch (\Exception $e) {
            throw new \Exception("Erro ao listar Smartphones: " . $e->getMessage());
        }
    }
    public function excluir($idsmartphone)
    {
        try {
            $sql = "DELETE FROM $this->tabela WHERE idsmartphone = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([$idsmartphone]);
            $this->db->closeConnection();
        } catch (\Exception $e) {
            throw new \Exception("Erro ao excluir Smartphone: " . $e->getMessage());
        }
    }
    public function buscarPorId($idsmartphone)
    {
        try {
            $sql = "SELECT * FROM $this->tabela WHERE idsmartphone = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([$idsmartphone]);
            $smartphones = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->db->closeConnection();
            return $smartphones;
        } catch (\Exception $e) {
            throw new \Exception("Erro ao buscar Smartphone: " . $e->getMessage());
        }
    }
    public function atualizar(Smartphones $smartphones)
    {
        try {
            $sql = "UPDATE $this->tabela SET nomesmartphone = ?, descricaosmartphone = ?, precosmartphone = ? WHERE idsmartphone = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([
                $smartphones->getNomeSmartphone(),
                $smartphones->getDescricaoSmartphone(),
                $smartphones->getPrecoSmartphone(),
                $smartphones->getIdSmartphone()
            ]);
            $this->db->closeConnection();
        } catch (\Exception $e) {
            throw new \Exception("Erro ao atualizar Smartphones: " . $e->getMessage());
        }
    }
}

