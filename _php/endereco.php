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
            <form method="post">


                <label for="pessoa-rg"> ID Pessoa</label><br>
                <select name="idPessoa" id="idpes">
                    <option value="">-- selecione a pessoa --</option>
                    <?php
                    $sqlPessoas = "SELECT id_pessoa, pessoa_nome FROM tab_pessoa ORDER BY id_pessoa";
                    $resP = $conn->query($sqlPessoas);
                    if ($resP) {
                        while ($r = $resP->fetch_assoc()) {
                            $id = htmlspecialchars($r['id_pessoa']);
                            $nome = htmlspecialchars($r['pessoa_nome']);
                            echo "<option value='$id'>$id - $nome</option>";
                        }
                    }
                    ?>

                </select> <br><br>

                <label for="endereco"> Endereço</label><br>
                <input type="text" name="end" id="logradouro"><br><br>
                <label for="numero"> Numero</label><br>
                <input type="number" name="num"><br><br>
                <label for="bairro"> Bairro</label><br>
                <input type="text" name="bai" id='bairro'><br><br>

                <label for="cidade"> Cidade</label><br>
                <input type="text" name="cid" id="localidade"><br><br>
                <label for="CEP"> Cep</label><br>
                <input type="text" name="cep" id="ceep" onblur="buscarCep()"><br><br>
                <label for="observacao"> Obs</label><br>
                <input type="text" name="obs" id="obs"><br><br>
                <label for="tipo"> Pessoa endereço tipo</label><br>
                <select name="idTipo" id="pessoaTipo">

                    <?php
                    $sqlPessoas = "SELECT pessoa_tipo_end_id, pessoa_tipo_end_descricao FROM pessoa_tipo_endereco ORDER BY pessoa_tipo_end_id";
                    $resP = $conn->query($sqlPessoas);
                    if ($resP) {
                        while ($r = $resP->fetch_assoc()) {
                            $id = htmlspecialchars($r['pessoa_tipo_end_id']);
                            $desc = htmlspecialchars($r['pessoa_tipo_end_descricao']);
                            echo "<option value='$id'>$id - $desc </option>";
                        }
                    }
                    ?>


                </select> <br><br>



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

    if ($_SERVER['REQUEST_METHOD'] == ('POST')) {

        $id = $_POST['idPessoa'];
        $end = $_POST['end'];
        $num = $_POST['num'];
        $bai = $_POST['bai'];
        $cid = $_POST['cid'];
        $cep = $_POST['cep'];
        $obs = $_POST['obs'];
        $idTipo = $_POST['idTipo'];

        $sql = "INSERT INTO pessoa_enderecos(
        pessoa_endereco_id_pessoa,
        pessoa_endereco_end,
        pessoa_endereco_numero,
        pessoa_endereco_bairro,
        pessoa_endereco_cidades,
        pessoa_endereco_cep,
        pessoa_endereco_obs,
        pessoa_endereco_tipo
        )VALUES(
        '$id',
        '$end',
        '$num',
        '$bai',
        '$cid',
        '$cep',
        '$obs',
        '$idTipo'
        )";

        mysqli_query($conn, $sql);

        mysqli_close($conn);
    }

    ?>

    <script src="../_js/end.js"></script>

</body>

</html>