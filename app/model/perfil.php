<?php

class Perfil
{
    private $codigoPerfil;
    private $nome;

    public function __construct($codigoPerfil, $nome)
    {
        $this->codigoPerfil = $codigoPerfil;
        $this->nome = $nome;
    }

    public function getCodigoPerfil()
    {
        return $this->codigoPerfil;
    }

    public function setCodigoPerfil($codigoPerfil)
    {
        $this->codigoPerfil = $codigoPerfil;
        return $this;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
        return $this;
    }
}