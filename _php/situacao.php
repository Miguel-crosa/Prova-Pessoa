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
    <title>Situação Cadastro</title>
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

                <label for="situacao_desc">Descrição</label><br>
                <input type="text" placeholder="descrição da situação" name="descricao" required><br><br>

                <label for="situacao_obs">Observações</label><br>
                <textarea name="observacoes" placeholder="observações adicionais" rows="4" style="width: 100%; max-width: 360px; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.06); background: rgba(255, 255, 255, 0.02); color: var(--text); resize: vertical;"></textarea><br><br>

                <label for="situacao_restricao">Restrição</label><br>
                <select name="restricao" id="restricao">
                    <option value="Não">Não</option>
                    <option value="Sim">Sim</option>
                </select><br><br>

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
        $observacoes = $_POST['observacoes'];
        $restricao = $_POST['restricao'];

        $sql = "INSERT INTO pessoa_situacao(
        pessoa_situacao_desc,
        pessoa_situacao_obs,
        pessoa_situacao_restricao
        ) VALUES(
        '$descricao',
        '$observacoes',
        '$restricao'
        )";

        mysqli_query($conn, $sql);

        mysqli_close($conn);
    }

    ?>

</body>

</html>