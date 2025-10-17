<?php
// Pet.php
require_once 'Cliente.php';

class Pet {
    private $nome;
    private $especie;
    private $raca;
    private $idade;
    private $dono; // objeto Cliente

    public function __construct($nome='',$especie='',$raca='',$idade=0, $dono=null) {
        $this->nome = $nome;
        $this->especie = $especie;
        $this->raca = $raca;
        $this->idade = $idade;
        $this->dono = $dono;
    }

    public function getNome() { return $this->nome; }
    public function setNome($n) { $this->nome = $n; }

    public function getDono() { return $this->dono; }
    public function setDono($d) { $this->dono = $d; }

    public function apresentar() {
        $donoNome = $this->dono ? $this->dono->getNome() : 'Sem dono';
        return "Pet: {$this->nome} | Espécie: {$this->especie} | Dono: {$donoNome}";
    }
}
?>
