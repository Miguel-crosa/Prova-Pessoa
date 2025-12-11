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
    <title>Documentos Cadastro</title>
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
                <label for="pessoa_nome"> Nome</label><br>
                <input type="text" placeholder="nome" name="nome" required><br><br>
                <label for="pessoa_tipo"> Tipo</label><br>
                <select name="tipo" id="tipos">

                    <?php
                    $sqlPessoas = "SELECT tipo_pessoa_id, tipo_pessoa_descricao FROM tipo_pessoa ORDER BY tipo_pessoa_id";
                    $resP = $conn->query($sqlPessoas);
                    if ($resP) {
                        while ($r = $resP->fetch_assoc()) {
                            $id = htmlspecialchars($r['tipo_pessoa_id']);
                            $desc = htmlspecialchars($r['tipo_pessoa_descricao']);
                            echo "<option value='$id'>$id - $desc</option>";
                        }
                    }
                    ?>

                </select><br><br>
                <label for="pessoa_documentos"> Documentos</label><br>
                <select name="documentos" id="documentos">

                    <?php
                    $sqlPessoas = "SELECT id_pessoa_documento, pessoa_documento_cpf, pessoa_documento_cnpj FROM pessoa_documento ORDER BY id_pessoa_documento";
                    $resP = $conn->query($sqlPessoas);
                    if ($resP) {
                        while ($r = $resP->fetch_assoc()) {
                            $id = htmlspecialchars($r['id_pessoa_documento']);
                            $cpf = htmlspecialchars($r['pessoa_documento_cpf']);
                            $cnpj = htmlspecialchars($r['pessoa_documento_cnpj']);
                            if ($cpf == "" || $cpf == " ") {
                                echo "<option value='$id'>$id - cnpj: $cnpj </option>";
                            } else if ($cpnj == "" || $cnpj == " ") {
                                echo "<option value='$id'>$id - cpf: $cpf </option>";
                            }
                        }
                    }
                    ?>

                </select><br><br>
                <label for="pessoa_situacao"> Situação</label><br>
                <select name="situacao" id="situacao">

                    <?php
                    $sqlPessoas = "SELECT pessoa_situacao_descricao, pessoa_situacao_desc FROM pessoa_situacao ORDER BY pessoa_situacao_descricao";
                    $resP = $conn->query($sqlPessoas);
                    if ($resP) {
                        while ($r = $resP->fetch_assoc()) {
                            $id = htmlspecialchars($r['pessoa_situacao_descricao']);
                            $desc = htmlspecialchars($r['pessoa_situacao_desc']);
                            echo "<option value='$id'>$id - $desc </option>";
                        }
                    }
                    ?>
                </select> <br><br>
                <label for="pessoa_telefone"> Telefone</label><br>
                <input type="text" placeholder="00 00000000" name="telefone" required><br><br>
                <label for="pessoa_celular"> Celular</label><br>
                <input type="text" placeholder="00 00000000" name="celular" required><br><br>
                <label for="pessoa_email"> Email</label><br>
                <input type="text" placeholder="pessoa@email.com" name="email" required><br><br>
                <label for="pessoa_data_cadastro"> Data Cadastro</label><br>
                <input type="date" name="data" required><br><br>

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
        $nome = $_POST['nome'];
        $tipo = $_POST['tipo'];
        $documentos = $_POST['documentos'];
        $situacao = $_POST['situacao'];
        $telefone = $_POST['telefone'];
        $celular = $_POST['celular'];
        $email = $_POST['email'];
        $dataCadastro = $_POST['data'];

        $data2 = strtotime($dataCadastro);
        $dataFinal = date("Y/m/d", $data2);



        $sql = "INSERT INTO tab_pessoa(
        pessoa_nome,
        pessoa_tipo,
        pessoa_documentos,
        pessoa_situacao,
        pessoa_telefone,
        pessoa_celular,
        pessoa_emai,
        pessoa_data_cadastro
        ) VALUES(
        '$nome',
        '$tipo',
        '$documentos',
        '$situacao',
        '$telefone',
        '$celular',
        '$email',
        '$dataFinal'
        )";

        mysqli_query($conn, $sql);

        mysqli_close($conn);
    }

    ?>

</body>

</html>