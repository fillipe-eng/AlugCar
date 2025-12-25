<?php
$servername = "localhost";
$username = "anunciante_user"; // Ajuste conforme seu banco
$password = "senha_anunciante";
$database = "alugcar";

// Estabelecendo conexão
$conn = new mysqli($servername, $username, $password, $database);


// Verificando conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
echo "Conectado com sucesso!<br>";

function login($conn)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acessar'])) {
        if (!empty($_POST['email']) && !empty($_POST['senha']) && isset($_POST['tipo_tabela'])) {
            $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
            $senha = sha1($_POST['senha']);
            $tabela = $_POST['tipo_tabela'] == 0 ? 'Cliente' : 'Proprietario';
            
            $query = "SELECT * FROM $tabela WHERE Email = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user && password_verify($senha, $user['Senha'])) {
                session_start();
                $_SESSION['nome'] = $user['Nome'];
                $_SESSION['id'] = $user['IdCliente'] ?? $user['IdProprietario'];
                $_SESSION['ativa'] = true;
                $_SESSION['email'] = $user['Email'];
                header("Location: inicio.php");
                exit();
            } else {
                echo "E-mail ou senha incorretos.";
            }
        } else {
            echo "Preencha todos os campos.";
        }
    } else {
        echo "Por favor, acesse a página via formulário.";
    }
}

login($conn);




function logout(){
    session_start();
    session_unset();
    session_destroy();
    header("Location: index.php");
}
?>
