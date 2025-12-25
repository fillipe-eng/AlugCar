<?php
session_start();
require_once "conexao.php";

// Verifica se o ID do carro foi passado
$idCarro = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Consulta o telefone do anunciante baseado no ID do carro
$query = "SELECT u.telefone FROM carro c INNER JOIN usuario u ON c.idUsuario = u.idUsuario WHERE c.idCarro = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $idCarro);
$stmt->execute();
$result = $stmt->get_result();
$dados = $result->fetch_assoc();

if ($dados) {
    $telefone = preg_replace('/[^0-9]/', '', $dados['telefone']); // Remove qualquer caractere não numérico
    $urlWhatsapp = "https://wa.me/55$telefone";
    header("Location: $urlWhatsapp");
    exit();
} else {
    echo "<p>Erro: Não foi possível encontrar o contato do anunciante.</p>";
}
?>
