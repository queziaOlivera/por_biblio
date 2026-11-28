
<?php
require_once "conexao.php";

$erros = [];
$sucesso = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);

    $foto = "";

    if ($nome == "") {
        $erros[] = "Informe o nome do leitor.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Informe um e-mail válido.";
    }

    if ($telefone == "") {
        $erros[] = "Informe o telefone.";
    }

    // Upload opcional da foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] != 4) {

        if ($_FILES['foto']['error'] == 0) {

            $pasta = "uploads/leitores/";

            if (!is_dir($pasta)) {
                mkdir($pasta, 0775, true);
            }

            $nomeOriginal = $_FILES['foto']['name'];
            $temporario = $_FILES['foto']['tmp_name'];

            $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($extensao, $permitidas)) {

                $foto = uniqid() . "." . $extensao;

                if (!move_uploaded_file($temporario, $pasta . $foto)) {
                    $erros[] = "Erro ao enviar a foto.";
                }

            } else {
                $erros[] = "Formato de foto inválido.";
            }

        } else {
            $erros[] = "Falha no envio da foto.";
        }
    }

    if (count($erros) == 0) {

        $sql = "INSERT INTO tb_leitor
                (nome, email, telefone, foto)
                VALUES (?, ?, ?, ?)";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param(
            $comando,
            "ssss",
            $nome,
            $email,
            $telefone,
            $foto
        );

        if (mysqli_stmt_execute($comando)) {
            header("Location: leitores.php?msg=Leitor cadastrado com sucesso");
            exit;
        } else {
            $erros[] = "Erro ao cadastrar o leitor.";
        }
    }
}

$sql = "SELECT * FROM tb_leitor ORDER BY nome ASC";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leitores - Biblioteca</title>
</head>
<body>

    <h1>Cadastro de Leitores</h1>

    <?php
    if ($sucesso != "") {
        echo $sucesso . "<br><br>";
    }

    foreach ($erros as $erro) {
        echo $erro . "<br>";
    }
    ?>

    <h2>Novo Leitor</h2>

    <form method="POST" action="leitores.php" enctype="multipart/form-data">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Telefone:</label>
        <input type="text" name="telefone" required>

        <br><br>

        <label>Foto:</label>
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">

        <br><br>

        <button type="submit">Cadastrar Leitor</button>

    </form>

    <hr>

    <h2>Leitores Cadastrados</h2>

    <?php
    if (mysqli_num_rows($resultado) == 0) {

        echo "Nenhum leitor cadastrado.";

    } else {

        while ($leitor = mysqli_fetch_assoc($resultado)) {

            echo "Nome: " . htmlspecialchars($leitor['nome']) . "<br>";
            echo "E-mail: " . htmlspecialchars($leitor['email']) . "<br>";
            echo "Telefone: " . htmlspecialchars($leitor['telefone']) . "<br>";

            if (!empty($leitor['foto'])) {
                echo "<img src='uploads/leitores/" .
                     htmlspecialchars($leitor['foto']) .
                     "' width='100'><br>";
            }

            echo "<a href='editar_leitor.php?idleitor=" .
                 $leitor['idleitor'] . "'>Editar</a>";

            echo "<hr>";
        }
    }
    ?>

</body>
</html>
