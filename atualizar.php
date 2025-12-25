<?php
session_start();

// Verifique se o usuário está autenticado
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];

    // Conecte-se ao banco de dados
    $conn = new mysqli('localhost', 'root', '', 'nome_do_banco');

    // Verifique a conexão
    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }

    // Verifique se o formulário foi enviado
    if (isset($_POST['atualizar'])) {
        $nome = $_POST['nome'];
        $telefone = $_POST['telefone'];
        $senha = $_POST['senha'];

        // Se uma nova senha foi fornecida, faça a hash dela
        if (!empty($senha)) {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            // Atualize a senha no banco
            $query = "UPDATE usuario SET nome = ?, telefone = ?, senha = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sssi", $nome, $telefone, $senha_hash, $id);
        } else {
            // Se a senha não foi alterada, apenas atualize o nome e telefone
            $query = "UPDATE usuario SET nome = ?, telefone = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssi", $nome, $telefone, $id);
        }

        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "Perfil atualizado com sucesso!";
        } else {
            echo "Não houve alterações ou erro na atualização.";
        }

        // Feche a conexão
        $stmt->close();
        $conn->close();
    }
} 
?>
<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Conta</title>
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
        <h2>Atualizar Dados</h2>
        <form action="" method="POST">
    <fieldset>
        <legend>Atualize suas informações</legend>

        <!-- Campo Nome -->
        <label for="nome">Nome:</label>
        <input type="text" name="nome" value="<?php echo isset($usuario['nome']) ? $usuario['nome'] : ''; ?>" required>

        <!-- Campo Email (não pode ser alterado) -->
        <label for="email">E-mail (não pode ser alterado):</label>
        <input type="email" name="email" value="<?php echo isset($usuario['email']) ? $usuario['email'] : ''; ?>" readonly>

        <!-- Campo Telefone -->
        <label for="telefone">Telefone:</label>
        <input type="text" name="telefone" value="<?php echo isset($usuario['telefone']) ? $usuario['telefone'] : ''; ?>" required>

        <!-- Campo Nova Senha -->
        <label for="senha">Nova Senha (deixe em branco para manter a atual):</label>
        <input type="password" name="senha" placeholder="Nova senha">

        <!-- Botão de envio -->
        <input type="submit" name="atualizar" value="Atualizar">
    </fieldset>
</form>
    </main>
</body>
</html>
