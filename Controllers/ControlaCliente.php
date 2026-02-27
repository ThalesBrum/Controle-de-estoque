<?php

include '../Apoio/Database.php';

class ControlaCliente
{
    private $tabela3 = 'clientes';
    private $db;
    private $connection;

    public function __construct()
    {
        $this->db = new Database();
        $this->connection = $this->db->getConnection();
    }

    public function salvarCliente(Cliente $cliente){
        try {
            $sql = "INSERT INTO $this->tabela3 (nomecliente, cpfcliente, enderecocliente) VALUES (?, ?, ?)";
            $stmt = $this->connection->prepare($sql);

            $stmt->execute([$cliente->getNomecliente(), $cliente->getCpfcliente(), $cliente->getEnderecocliente()]);

            $this->db->closeConnection();
        } catch (\Exception $e) {
            throw new \Exception("Error to insert user: " . $e->getMessage());
        }
    }
    public function listarCliente()
    {
        try {
            $sql = "SELECT * FROM $this->tabela3";
            $stmt = $this->connection->query($sql);
            $cliente = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $this->db->closeConnection();
            return $cliente;
        } catch (\Exception $e) {
            throw new \Exception("Erro ao listar Clientes: " . $e->getMessage());
        }
    }
    public function excluirCliente($idcliente)
    {
        try {
            $sql = "DELETE FROM $this->tabela3 WHERE idcliente = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([$idcliente]);
            $this->db->closeConnection();
        } catch (\Exception $e) {
            throw new \Exception("Erro ao excluir Cliente: " . $e->getMessage());
        }
    }
    public function buscarPorIdCliente($idcliente)
    {
        try {
            $sql = "SELECT * FROM $this->tabela3 WHERE idcliente = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([$idcliente]);
            $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->db->closeConnection();
            return $cliente;
        } catch (\Exception $e) {
            throw new \Exception("Erro ao buscar Cliente: " . $e->getMessage());
        }
    }
    public function atualizarCliente(Cliente $cliente)
    {
        try {
            $sql = "UPDATE $this->tabela3 SET nomecliente = ?, cpfcliente = ?, enderecocliente = ? WHERE idcliente = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([
                $cliente->getNomecliente(),
                $cliente->getCpfcliente(),
                $cliente->getEnderecocliente(),
                $cliente->getIdcliente()
            ]);
            $this->db->closeConnection();
        } catch (\Exception $e) {
            throw new \Exception("Erro ao atualizar Cliente: " . $e->getMessage());
        }
    }
}
