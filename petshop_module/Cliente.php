<?php
// Cliente.php
require_once 'Pessoa.php';

class Cliente extends Pessoa {
    private $telefone;
    private $endereco;

    public function __construct($nome='',$cpf='',$email='',$telefone='',$endereco='') {
        parent::__construct($nome,$cpf,$email);
        $this->telefone = $telefone;
        $this->endereco = $endereco;
    }

    public function getTelefone() { return $this->telefone; }
    public function setTelefone($t) { $this->telefone = $t; }

    public function getEndereco() { return $this->endereco; }
    public function setEndereco($e) { $this->endereco = $e; }

    public function apresentar() {
        return "Cliente: {$this->nome} | Telefone: {$this->telefone} | Email: {$this->getEmail()}";
    }
}
?>
