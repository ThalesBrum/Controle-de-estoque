<?php

class Computadores
{
    private $idcomputador;
    private $nomecomputador;
    private $descricaocomputador;
    private $precocomputador;
    
    public function __construct($nomecomputador, $descricaocomputador, $precocomputador)
    {
        
        $this->nomecomputador = $nomecomputador;
        $this->descricaocomputador = $descricaocomputador;
        $this->precocomputador = $precocomputador;
    }

    public function getIdcomputador()
    {
        return $this->idcomputador;
    }

    public function setIdcomputador($idcomputador)
    {
        $this->idcomputador = $idcomputador;
    }

    public function getNomecomputador()
    {
        return $this->nomecomputador;
    }

    public function setNomecomputador($nomecomputador)
    {
        $this->nomecomputador = $nomecomputador;
    }

    public function getDescricaocomputador()
    {
        return $this->descricaocomputador;
    }

    public function setDescricaocomputador($descricaocomputador)
    {
        $this->descricaocomputador = $descricaocomputador;
    }

    public function getPrecocomputador()
    {
        return $this->precocomputador;
    }

    public function setPrecocomputador($precocomputador)
    {
        $this->precocomputador = $precocomputador;
    }
}
