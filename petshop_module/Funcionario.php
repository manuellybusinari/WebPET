<?php
// Funcionario.php
require_once 'Pessoa.php';

class Funcionario extends Pessoa {
    private $cargo;
    private $salario;

    public function __construct($nome='',$cpf='',$email='',$cargo='',$salario=0.0) {
        parent::__construct($nome,$cpf,$email);
        $this->cargo = $cargo;
        
    }

    public function getCargo() { return $this->cargo; }
    public function setCargo($c) { $this->cargo = $c; }

    public function getSalario() { return $this->salario; }
    public function setSalario($s) { $this->salario = $s; }

    public function apresentar() {
        return "Funcionário: {$this->nome} | Cargo: {$this->cargo}";
    }
}
?>
