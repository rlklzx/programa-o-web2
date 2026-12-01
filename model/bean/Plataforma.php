<?php
class Plataforma {
    private $id_plataforma;
    public function getId() { return $this->id_plataforma; }
    public function setId($valor) { $this->id_plataforma = $valor; }
    private $nome;
    public function getNome() { return $this->nome; }
    public function setNome($valor) { $this->nome = $valor; }
}
