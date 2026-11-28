
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
</head>
<body>

    <h1>Biblioteca</h1>
    <h2>Menu principal</h2>

    <p>
        Bem-vindo,
        <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!
    </p>

    <h3>Categorias</h3>
    <a href="cad_categoria.php">Cadastrar categoria</a><br>
    <a href="listar_categorias.php">Listar categorias</a>

    <h3>Livros</h3>
    <a href="cad_livro.php">Cadastrar livro</a><br>
    <a href="listar_livros.php">Listar livros</a>

    <h3>Leitores</h3>
    <a href="cad_leitor.php">Cadastrar leitor</a><br>
    <a href="listar_leitores.php">Listar leitores</a>

    <h3>Empréstimos</h3>
    <a href="cad_emprestimo.php">Registrar empréstimo</a><br>
    <a href="listar_emprestimos.php">Listar empréstimos</a>

    <br><br>
    <a href="logout.php">Sair do sistema</a>

</body>
</html>
