
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
</head>
<body>

    <h1>Cadastrar Usuário</h1>

    <form action="salvar_usuario.php" method="POST">

        Nome:<br>
        <input type="text" name="nome" required>
        <br><br>

        E-mail:<br>
        <input type="email" name="email" required>
        <br><br>

        Senha:<br>
        <input type="password" name="senha" required>
        <br><br>

        Tipo:<br>
        <select name="tipo" required>
            <option value="Administrador">Administrador</option>
            <option value="Funcionario">Funcionário</option>
        </select>
        <br><br>

        <button type="submit">Cadastrar</button>

    </form>

    <a href="index.php">Voltar para o login</a>

</body>
</html>
