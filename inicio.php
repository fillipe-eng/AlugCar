<?php
include 'conexao.php';
session_start(); 
$seguranca = isset($_SESSION['ativa']) ? TRUE : header("location: login.php");


?>


<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AlugCar</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="inicio.php">Início</a></li>
                <li><a href="atualizar.php">Atualizar</a></li>
                <li><a href="faq.php">FAQ</a></li>
                <li><a href="logout.php">Sair</a></li>
                
               
            </ul>
        </nav>
    </header>
    <main>
        <<div class="carros-container">
    <div class="carro">
        <img src="fotos/gol.jpeg" alt="Carro 1">
        
        <h3>Gol G8</h3>
        <p>Gol Branco G8 2021/22 
            Valor da quinzena: R$1.200,00
            Seguro, IPVA e Pneus incluso
        </p>
    </div>
    <div class="carro">
        <img src="fotos/kwid.jpeg" alt="Carro 2">
        <h3>Renault Kwid</h3>
        <p>
            Renault Kwid Zen branco 2021/22
            Valor semanal: R$500,00
            Seguro incluso
            Manutenção repartida
        </p>
    </div>
    <div class="carro">
        <img src="fotos/uno.jpeg" alt="Carro 3">
        <h3>Fiat Uno</h3>
        <p>
            Oportunidade!!!
            Contrato com promessa de compra.
            Valor da quinzena: R$1.400,00
            Valor total para o carro ser seu: R$ 84.000,00
        </p>
    </div>
</div>

    </main>
    
</body>
</html>