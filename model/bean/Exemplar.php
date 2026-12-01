<?php
class Exemplar {
    private $id_exemplar;
    public function getId() { return $this->id_exemplar; }
    public function setId($valor) { $this->id_exemplar = $valor; }
    private $codigo;
    public function getCodigo() { return $this->codigo; }
    public function setCodigo($valor) { $this->codigo = $valor; }
    private $id_jogo;
    public function getIdJogo() { return $this->id_jogo; }
    public function setIdJogo($valor) { $this->id_jogo = $valor; }
}
