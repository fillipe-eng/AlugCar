<?php 
require_once "conexao.php";  // Conexão com o banco de dados
if (isset($_POST['acessar'])) {
    login($conn);  // Função de login que você já criou   
}
// Recuperando dados do formulário
if (isset($_POST['acessar']) && !empty($_POST['email']) && !empty($_POST['senha'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Consulta ao banco para buscar o usuário
    $query = "SELECT * FROM usuario WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // Verificando se o hash da senha fornecida corresponde ao armazenado
    if ($user && sha1($senha) === $user['senha']) {
        // Login bem-sucedido
        session_start();
        $_SESSION['nome'] = $user['nome'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['ativa'] = TRUE;
        header("Location: inicio.php");
        exit();
    } else {
        // E-mail ou senha incorretos
        echo "E-mail ou senha inválidos!";
    }
} else {
    echo "Preencha todos os campos.";
}

var_dump($_POST);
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
    <main>
        <form action="" method="post">
            <fieldset>
                <legend>Faça seu Login</legend>
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="E-mail..." required><br>

                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Senha..." required><br>

                <p><a href="criar_usuario.php">Criar Conta</a></p> <!-- Link para criação de conta -->

                <input type="submit" name="acessar" value="Acessar">
            </fieldset>
        </form>
    </main>
    <footer>
    <p><a href="faq.php">Principais Dúvidas</a></p>
    </footer>
</body>
</html>
