<?php
require_once "conexao.php"; // Arquivo de conexão com o banco

// Processar o envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obter dados do formulário
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $tipo_usuario = $_POST['tipo_usuario'];
    $senha = sha1($_POST['senha']);

    // Validação simples para garantir que todos os campos foram preenchidos
    if (!empty($nome) && !empty($email) && !empty($telefone) && !empty($tipo_usuario) && !empty($senha)) {
        // Verificar se o e-mail já existe
        $sql_check_email = "SELECT * FROM usuario WHERE email = ?";
        $stmt_check = mysqli_prepare($conn, $sql_check_email);
        mysqli_stmt_bind_param($stmt_check, "s", $email);
        mysqli_stmt_execute($stmt_check);
        $result = mysqli_stmt_get_result($stmt_check);
        
        if (mysqli_num_rows($result) > 0) {
            echo "E-mail já está em uso!"; // Mensagem de erro
        } else {
            

            // Inserir dados na tabela
            $sql_insert = "INSERT INTO usuario (nome, email, telefone, tipo_usuario, senha) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql_insert);
            mysqli_stmt_bind_param($stmt, "sssss", $nome, $email, $telefone, $tipo_usuario, $senha);
            if (mysqli_stmt_execute($stmt)) {
                echo "Usuário cadastrado com sucesso! Agora você pode <a href='index.php'>fazer login</a>.";
            } else {
                echo "Erro ao cadastrar usuário: " . mysqli_error($conn); // Exibe erro no caso de falha
            }
        }
    } else {
        echo "Por favor, preencha todos os campos!";
    }
}
?>

<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - AlugCar</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main>
        <h2>Criar Conta</h2>
        <form action="criar_usuario.php" method="post">
            <fieldset>
                <legend>Preencha os dados</legend>
                
                <label for="nome">Nome:</label>
                <input type="text" name="nome" placeholder="Nome completo" required>

                <label for="email">E-mail:</label>
                <input type="email" name="email" placeholder="E-mail" required>

                <label for="telefone">Telefone:</label>
                <input type="text" name="telefone" placeholder="Telefone" required> <br>

                <label for="tipo_usuario">Tipo de Usuário:</label>
                <select name="tipo_usuario" required>
                    <option value="motorista">Motorista</option>
                    <option value="anunciante">Anunciante</option>
                </select> <br> <br>

                <label for="senha">Senha:</label>
                <input type="password" name="senha" placeholder="Senha" required>

                <input type="submit" name="criar_conta" value="Criar Conta">
            </fieldset>
        </form>
    </main>
</body>
</html>
