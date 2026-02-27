<?php
class Cliente
{
    private $idcliente;
    private $nomecliente;
    private $cpfcliente;
    private $enderecocliente;
    
    public function __construct($nomecliente, $cpfcliente, $enderecocliente)
    {
        
        $this->nomecliente = $nomecliente;
        $this->cpfcliente = $cpfcliente;
        $this->enderecocliente = $enderecocliente;
    }

    public function getIdcliente()
    {
        return $this->idcliente;
    }

    public function setIdcliente($idcliente)
    {
        $this->idcliente = $idcliente;
    }

    public function getNomecliente()
    {
        return $this->nomecliente;
    }

    public function setNomecliente($nomecliente)
    {
        $this->nomecliente = $nomecliente;
    }

    public function getCpfcliente()
    {
        return $this->cpfcliente;
    }

    public function setCpfcliente($cpfcliente)
    {
        $this->cpfcliente = $cpfcliente;
    }

    public function getEnderecocliente()
    {
        return $this->enderecocliente;
    }

    public function setEnderecocliente($enderecocliente)
    {
        $this->enderecocliente = $enderecocliente;
    }
}