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
    <title>Contas Bancárias - Pessoa</title>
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

                <label for="pessoa_id">Pessoa</label><br>
                <select name="pessoa_id" required>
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
                </select> <br> <br>

                <label for="conta_banco">Banco</label>
                <input type="text" name="conta_banco" placeholder="Nome do banco" required> <br> <br>

                <label for="conta_agencia">Agência</label>
                <input type="text" name="conta_agencia" placeholder="Agência" required> <br> <br>

                <label for="contas_gerente">Gerente / Observações</label>
                <input type="text" name="contas_gerente" placeholder="Nome do gerente / info" required> <br> <br>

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

    if ($_SERVER["REQUEST_METHOD"] === 'POST') {
        $pessoa_id = $_POST['pessoa_id'];
        $conta_banco = $_POST['conta_banco'];
        $conta_agencia = $_POST['conta_agencia'];
        $contas_gerente = $_POST['contas_gerente'];


        $sql = "INSERT INTO pessoa_contas_bancarias (
                pessoa_id,
                pessoa_conta_banco,
                pessoa_contas_agencia,
                pessoa_contas_gerente
            ) VALUES (
                '$pessoa_id',
                '$conta_banco',
                '$conta_agencia',
                '$contas_gerente'
            )";


        mysqli_query($conn, $sql);
    }

    ?>

</body>

</html>