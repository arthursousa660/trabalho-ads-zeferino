<?php
// Ativa exibição de erros
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Conexão com MySQL
$conn = new mysqli("localhost", "root", "", "oldfilmes");
if ($conn->connect_error) {
    header("Location: erro_login.php?mensagem=" . urlencode("Erro de conexão com o banco de dados."));
    exit;
}

// Recebe dados do formulário
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

// Valida campos
if (empty($email) || empty($senha)) {
    header("Location: erro_login.php?mensagem=" . urlencode("Todos os campos são obrigatórios."));
    exit;
}

// Valida formato de e-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: erro_login.php?mensagem=" . urlencode("E-mail inválido."));
    exit;
}

// Busca usuário no banco
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: erro_login.php?mensagem=" . urlencode("E-mail não cadastrado."));
    exit;
}

$usuario = $result->fetch_assoc();

// Verifica senha
if (password_verify($senha, $usuario['senha'])) {
    // Login bem-sucedido, redireciona para página inicial (sucesso_login.php)
    header("Location: sucesso_login.php?nome=" . urlencode($usuario['nome']));
    exit;
} else {
    header("Location: erro_login.php?mensagem=" . urlencode("Senha incorreta."));
    exit;
}

$conn->close();
?>
