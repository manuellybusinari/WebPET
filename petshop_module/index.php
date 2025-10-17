<?php
require_once 'Cliente.php';
require_once 'Funcionario.php';
require_once 'Pet.php';

$cliente = new Cliente('Manuelly Businari', '123.456.789-00', 'manuelly@exemplo.com', '(11) 98765-4321', 'Rua das Flores, 100');
$funcionario = new Funcionario('Vitor Oliveira', '987.654.321-00', 'vitor@exemplo.com', 'Tosador', 1800.50);
$pet = new Pet('Hanna', 'Cachorro', 'SRD', 7, $cliente);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Sistema de Petshop - Módulo POO</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 30px;
    }

    h1 {
      text-align: center;
      color: #3e2723;
      margin-bottom: 40px;
    }

    .card {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      padding: 20px;
      margin: 20px auto;
      max-width: 700px;
    }

    .titulo {
      font-size: 1.3em;
      font-weight: bold;
      color: #5d4037;
      border-bottom: 2px solid #d7ccc8;
      padding-bottom: 8px;
      margin-bottom: 15px;
    }

    .info {
      font-size: 0.95em;
      color: #333;
      line-height: 1.6;
    }

    .negrito {
      font-weight: bold;
      color: #4a3f35;
    }

    .pet-container {
      display: flex;
      gap: 20px;
      align-items: flex-start;
      flex-wrap: wrap;
    justify-content: space-between;
    }

    .foto-pet {
      text-align: center;
      flex-shrink: 0;
    }

    .foto-pet img {
      width: 110px;
      height: 195px;
      object-fit: cover;
      border-radius: 12px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .foto-pet p {
      font-size: 0.85em;
      color: #666;
      margin-top: 5px;

      
    }

    footer {
      text-align: center;
      color: #888;
      margin-top: 50px;
      font-size: 0.85em;
    }

    @media (max-width: 600px) {
      .pet-container {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>

  <h1> Módulo de Cadastro - Petshop </h1>

  <!-- CLIENTE -->
  <div class="card">
    <div class="titulo">Informações do Cliente</div>
    <div class="info">
      <?php echo $cliente->apresentar(); ?><br>
      <span class="negrito">Endereço:</span> <?php echo $cliente->getEndereco(); ?>
    </div>
  </div>

  <!-- FUNCIONÁRIO -->
  <div class="card">
    <div class="titulo">Informações do Funcionário</div>
    <div class="info">
      <?php echo $funcionario->apresentar(); ?><br>
      <span class="negrito">E-mail:</span> <?php echo $funcionario->getEmail(); ?>
    </div>
  </div>

  <!-- PET -->
  <div class="card">
    <div class="titulo">Informações do Pet</div>
    <div class="pet-container">
      <div class="info">
        <?php echo $pet->apresentar(); ?><br>
        <span class="negrito">Raça:</span> SRD<br>
        <span class="negrito">Idade:</span> 7 anos
      </div>
      <div class="foto-pet">
        <img src="Hanna_img.jpeg" alt="Foto do Pet">
        <p>Foto do Pet</p>
      </div>
    </div>
  </div>

  <footer>
    Desenvolvido por Manuelly Businari • Atividade Agenda 09 - PHP POO
  </footer>

</body>
</html>
