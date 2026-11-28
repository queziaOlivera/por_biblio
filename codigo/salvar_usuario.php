
<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$tipo = $_POST['tipo'];

$senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO tb_usuario
        (nome, email, senha, tipo)
        VALUES (?, ?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $comando,
    "ssss",
    $nome,
    $email,
    $senha_criptografada,
    $tipo
);

if (mysqli_stmt_execute($comando)) {
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao cadastrar usuário.";
}
