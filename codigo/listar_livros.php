
<?php
require_once "verificar_sessao.php";
require_once "../conexao.php";

$texto = $_GET['texto'] ?? '';

$sql = "SELECT * FROM tb_livro
        WHERE titulo LIKE ?
        OR autor LIKE ?";

$pesquisa = "%" . $texto . "%";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ss", $pesquisa, $pesquisa);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Livros</title>

    <style>
        div {
            border-style: solid;
            padding: 10px;
        }

        .livros {
            border-color: blue;
        }

        .livro {
            border-color: black;
            margin: 10px;
        }
    </style>
</head>

<body>

    <h2>Lista de livros</h2>

    <form method="GET">

        Pesquisar livro:

        <input type="text" name="texto"
        value="<?php echo $texto; ?>">

        <input type="submit" value="Pesquisar">

    </form>

    <br>

    <a href="cadastrar_livro.php">Cadastrar novo livro</a>

    <br><br>

    <div class="livros">

        <?php

        if (mysqli_num_rows($resultado) == 0) {

            echo "Nenhum livro encontrado.";

        } else {

            while ($livro = mysqli_fetch_array($resultado)) {

                $idlivro = $livro['idlivro'];
                $titulo = $livro['titulo'];
                $autor = $livro['autor'];
                $editor = $livro['editor'];
                $ano = $livro['ano'];
                $quantidade = $livro['quantidade'];
                $disponivel = $livro['disponivel'];
                $foto = $livro['foto'];

                echo "<div class='livro'>";

                echo "Título: " . $titulo . "<br>";
                echo "Autor: " . $autor . "<br>";
                echo "Editora: " . $editor . "<br>";
                echo "Ano: " . $ano . "<br>";
                echo "Quantidade: " . $quantidade . "<br>";

                if ($disponivel == 1) {
                    echo "Disponível<br>";
                } else {
                    echo "Indisponível<br>";
                }

                if (!empty($foto)) {
                    echo "<img src='uploads/$foto' width='100'><br>";
                }

                echo "<br>";

                echo "<a href='editar_livro.php?idlivro=$idlivro'>Editar</a>";

                echo " | ";

                echo "<a href='excluir_livro.php?idlivro=$idlivro'
                onclick=\"return confirm('Deseja excluir este livro?')\">Excluir</a>";

                echo "</div>";
            }
        }

        ?>

    </div>

</body>
</html>
