<?php

$servername = "localhost";
$database = "pessoa";
$username = "root";
$password = "";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Conexão falhou: " . mysqli_connect_error());
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../_css/header.css">
    <link rel="stylesheet" href="../_css/main.css">
    <link rel="stylesheet" href="../_css/footer.css">
    <link rel="stylesheet" href="../_css/formulario.css">
    <title>Tipo Endereço Cadastro</title>
</head>

<body>
    <section class="header">
        <ul>
            <li><button onclick="window.location.href='./pessoa.php'">pessoa</button></li>
            <li><button onclick="window.location.href='./documentos.php'">documentos</button></li>
            <li><button onclick="window.location.href='./situacao.php'">situação</button></li>
            <li><button onclick="window.location.href='./tipo_pessoa.php'">tipo pessoa</button></li>
            <li><button onclick="window.location.href='./tipo_endereco.php'">tipo endereço</button></li>
            <li><button onclick="window.location.href='./endereco.php'">endereço</button></li>
            <li><button onclick="window.location.href='./contas_bancarias.php'">conta bancaria</button></li>
        </ul>
    </section>

    <section class="main">
        <div class="formulario">
            <form method="post" action="">

                <label for="tipo_end_descricao">Descrição</label><br>
                <input type="text" placeholder="descrição do tipo de endereço" name="descricao" required><br><br>

                <label for="tipo_end_observacao">Observações</label><br>
                <textarea name="observacao" placeholder="observações adicionais" rows="4"></textarea><br><br>

                <input type="submit" value="Enviar">
            </form>
        </div>
    </section>

    <section class="footer">
        <ul>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
    </section>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == ('POST')) {
        $descricao = $_POST['descricao'];
        $observacao = $_POST['observacao'];

        $sql = "INSERT INTO pessoa_tipo_endereco(
        pessoa_tipo_end_descricao,
        pessoa_tipo_end_observacao
        ) VALUES(
        '$descricao',
        '$observacao'
        )";

        mysqli_query($conn, $sql);

        mysqli_close($conn);
    }

    ?>

</body>

</html>