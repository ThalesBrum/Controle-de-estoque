<?php

class Smartphones
{
    private $idsmartphone;
    private $nomesmartphone;
    private $descricaosmartphone;
    private $precosmartphone;
    
    public function __construct($nomesmartphone, $descricaosmartphone, $precosmartphone)
    {
        
        $this->nomesmartphone = $nomesmartphone;
        $this->descricaosmartphone = $descricaosmartphone;
        $this->precosmartphone = $precosmartphone;
    }

    public function getIdsmartphone()
    {
        return $this->idsmartphone;
    }

    public function setIdsmartphone($idsmartphone)
    {
        $this->idsmartphone = $idsmartphone;
    }

    public function getNomesmartphone()
    {
        return $this->nomesmartphone;
    }

    public function setNomesmartphone($nomesmartphone)
    {
        $this->nomesmartphone = $nomesmartphone;
    }

    public function getDescricaosmartphone()
    {
        return $this->descricaosmartphone;
    }

    public function setDescricaosmartphone($descricaosmartphone)
    {
        $this->descricaosmartphone = $descricaosmartphone;
    }

    public function getPrecosmartphone()
    {
        return $this->precosmartphone;
    }

    public function setPrecosmartphone($precosmartphone)
    {
        $this->precosmartphone = $precosmartphone;
    }
}
