<?php
require_once "conexao.php";
session_start();

// Verificação de login e tipo de usuário
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'anunciante') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modelo = $_POST['modelo'];
    $marca = $_POST['marca'];
    $ano = $_POST['ano'];
    $preco = $_POST['preco'];
    $descricao = $_POST['descricao'];
    $IdAnunciante = $_SESSION['usuario']['IdUsuario'];

    // Processamento da imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nomeArquivo = uniqid() . "." . $extensao;
        $caminho = "uploads/" . $nomeArquivo;

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)) {
            // Insere no banco de dados
            $sql = "INSERT INTO carros (modelo, marca, ano, preco, descricao, imagem, IdAnunciante) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssisisi", $modelo, $marca, $ano, $preco, $descricao, $caminho, $IdAnunciante);

            if ($stmt->execute()) {
                echo "Carro adicionado com sucesso!";
            } else {
                echo "Erro ao adicionar o carro.";
            }
        } else {
            echo "Erro ao fazer upload da imagem.";
        }
    } else {
        echo "Imagem não enviada ou inválida.";
    }
}
?>
<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Carro - AlugCar</title>
    <link rel="stylesheet" href="styles.css">
</head>
<header>
        <nav>
            <ul>
                <li><a href="inicio.php">Início</a></li>
                <li><a href="atualizar.php">Atualizar</a></li>
                <li><a href="faq.php">FAQ</a></li>
                <li><a href="logout.php">Sair</a></li>
                
                <?php if ($_SESSION['tipo_usuario'] === 'anunciante'): ?>
                    <li><a href="adicionar_carro.php">Adicionar Carro</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
<body>
    <h1>Adicionar Carro</h1>
    <form action="adicionar_carro.php" method="post" enctype="multipart/form-data">
        <label for="modelo">Modelo:</label>
        <input type="text" name="modelo" id="modelo" required><br><br>

        <label for="marca">Marca:</label>
        <input type="text" name="marca" id="marca" required><br><br>

        <label for="ano">Ano:</label>
        <input type="number" name="ano" id="ano" min="1900" max="2099" required><br><br>

        <label for="preco">Preço (R$):</label>
        <input type="number" name="preco" id="preco" step="0.01" required><br><br>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao" rows="5" required></textarea><br><br>

        <label for="imagem">Imagem do Carro:</label>
        <input type="file" name="imagem" id="imagem" accept="image/*" required><br><br>

        <button type="submit">Adicionar Carro</button>
    </form>
</body>
</html>
