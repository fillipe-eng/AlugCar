<?php
session_start();
require_once "conexao.php";

// Verificação se o usuário está logado
if (!isset($_SESSION['ativa'])) {
    header("location: index.php");
    exit();
}

// Receber o ID do carro via GET (exemplo: carro.php?id=1)
$idCarro = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Consultar as informações do carro
$query = "SELECT c.*, u.nome AS nome_anunciante FROM carro c INNER JOIN usuario u ON c.idUsuario = u.idUsuario WHERE c.idCarro = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $idCarro);
$stmt->execute();
$result = $stmt->get_result();
$carro = $result->fetch_assoc();

if (!$carro) {
    echo "<p>Carro não encontrado!</p>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Carro - <?php echo htmlspecialchars($carro['modelo']); ?></title>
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
        <h2><?php echo htmlspecialchars($carro['modelo']); ?> - <?php echo htmlspecialchars($carro['marca']); ?></h2>
        
        <section class="car-gallery">
            <?php
            $imagens = glob("uploads/carros/{$carro['idCarro']}/*");
            if ($imagens) {
                foreach ($imagens as $imagem) {
                    echo "<img src='$imagem' alt='Imagem do carro' class='car-photo'>";
                }
            } else {
                echo "<p>Sem fotos disponíveis.</p>";
            }
            ?>
        </section>

        <section class="car-details">
            <h3>Ficha Técnica</h3>
            <p><strong>Marca:</strong> <?php echo htmlspecialchars($carro['marca']); ?></p>
            <p><strong>Modelo:</strong> <?php echo htmlspecialchars($carro['modelo']); ?></p>
            <p><strong>Ano:</strong> <?php echo htmlspecialchars($carro['ano']); ?></p>
            <p><strong>Preço do aluguel:</strong> R$ <?php echo number_format($carro['preco_aluguel'], 2, ',', '.'); ?>/dia</p>
            <p><strong>Descrição:</strong> <?php echo nl2br(htmlspecialchars($carro['descricao'])); ?></p>
            <p><strong>Anunciante:</strong> <?php echo htmlspecialchars($carro['nome_anunciante']); ?></p>
        </section>

        <section class="car-contract">
            <h3>Informações do Contrato</h3>
            <p><strong>Prazo mínimo:</strong> <?php echo htmlspecialchars($carro['prazo_minimo']); ?> meses</p>
            <p><strong>Quilometragem máxima:</strong> <?php echo htmlspecialchars($carro['quilometragem']); ?> km</p>
            <p><strong>Detalhes adicionais:</strong> <?php echo nl2br(htmlspecialchars($carro['detalhes_contrato'])); ?></p>
        </section>

        <div class="actions">
            <?php if ($_SESSION['tipo_usuario'] === 'motorista'): ?>
                <a href="negociar.php?id=<?php echo $carro['idCarro']; ?>" class="btn">Negociar</a>
            <?php elseif ($_SESSION['tipo_usuario'] === 'anunciante'): ?>
                <a href="gerar_contrato.php?id=<?php echo $carro['idCarro']; ?>" class="btn">Gerar Contrato</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
