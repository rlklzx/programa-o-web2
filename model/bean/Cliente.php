<?php
class Cliente {
    private $id_cliente;
    public function getId() { return $this->id_cliente; }
    public function setId($valor) { $this->id_cliente = $valor; }
    private $nome;
    public function getNome() { return $this->nome; }
    public function setNome($valor) { $this->nome = $valor; }
    private $cpf;
    public function getCpf() { return $this->cpf; }
    public function setCpf($valor) { $this->cpf = $valor; }
    private $email;
    public function getEmail() { return $this->email; }
    public function setEmail($valor) { $this->email = $valor; }
    private $telefone;
    public function getTelefone() { return $this->telefone; }
    public function setTelefone($valor) { $this->telefone = $valor; }
}
