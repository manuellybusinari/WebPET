    <?php
// Pessoa.php
class Pessoa {
    protected $nome;
    private $cpf;
    private $email;

    public function __construct($nome = '', $cpf = '', $email = '') {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->email = $email;
    }

    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }

    public function getCpf() { return $this->cpf; }
    public function setCpf($cpf) { $this->cpf = $cpf; }

    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function apresentar() {
        return "Nome: {$this->nome} | CPF: {$this->cpf} | Email: {$this->email}";
    }
}
?>

