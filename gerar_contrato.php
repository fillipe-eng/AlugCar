<?php
session_start();
if ($_SESSION['tipo_usuario'] !== 'anunciante') {
    header("location: inicio.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerar Contrato</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="inicio.php">Início</a></li>
            <li><a href="atualizar.php">Atualizar</a></li>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="logout.php">Sair</a></li>
            
        </ul>
    </nav>

    <main>
        <h2>Gerar Contrato</h2>
        <p>Escolha uma opção para criar o contrato:</p>
        <div class="btn-group">
            <a href="modelo_pagamento.php" class="btn">Usar Modelo</a>
            <a href="scaner_modelo.php" class="btn">Já Tenho Meu Modelo</a>
        </div>
    </main>

    <style>
        .btn-group {
            display: flex;
            gap: 15px;
        }
        .btn {
            padding: 15px 30px;
            background-color: #007BFF;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</body>
</html>
