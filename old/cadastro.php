<?php
$conn = new mysqli("localhost", "root", "", "oldfilmes");
if ($conn->connect_error) {
    header("Location: erro.php?mensagem=" . urlencode("Erro de conexão: " . $conn->connect_error));
    exit;
}

$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$senha = $_POST['senha'];
$confirmar = $_POST['confirmar'];

if (empty($nome) || empty($email) || empty($senha) || empty($confirmar)) {
    header("Location: erro.php?mensagem=" . urlencode("Todos os campos são obrigatórios."));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: erro.php?mensagem=" . urlencode("E-mail inválido."));
    exit;
}

if ($senha !== $confirmar) {
    header("Location: erro.php?mensagem=" . urlencode("As senhas não coincidem."));
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    header("Location: erro.php?mensagem=" . urlencode("Este e-mail já está cadastrado."));
    exit;
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $email, $senhaHash);

if ($stmt->execute()) {
    header("Location: sucesso.php"); // redireciona para página de sucesso
    exit;
} else {
    header("Location: erro.php?mensagem=" . urlencode("Erro ao cadastrar: " . $stmt->error));
    exit;
}

$conn->close();
?>
