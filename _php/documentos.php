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
    <style>
        #pessoasFisicas,
        #pessoasJuridicas {
            display: none;
        }

        #pessoasFisicas.ativo,
        #pessoasJuridicas.ativo {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .formulario form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
            align-items: center;
        }

        #area-escolha {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: center;
        }

        #botao1 {
            width: auto;
            margin-top: 10px;
        }
    </style>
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

                <div id="area-escolha">
                    <h3>Escolha qual pessoa você é</h3>
                    <select name="escolha" id="escolhas">
                        <option value="">--Escolha--</option>
                        <option value="pessoaFisica">Pessoa Física</option>
                        <option value="pessoaJuridica">Pessoa Jurídica</option>
                    </select><br><br>
                </div>

                <div id="pessoasFisicas">
                    <label for="pessoa-rg">RG</label>
                    <input type="text" name="rg" placeholder="RG">
                    <label for="pessoa-cpf">CPF</label>
                    <input type="text" name="cpf" placeholder="CPF">
                    <label for="pessoa-titulo">Título de Eleitor</label>
                    <input type="text" name="titulo" placeholder="Título de Eleitor">
                    <label for="pessoa-cnh">CNH</label>
                    <input type="text" name="cnh" placeholder="CNH">
                </div>

                <div id="pessoasJuridicas">
                    <label for="pessoa-cnpj">CNPJ</label>
                    <input type="text" name="cnpj" placeholder="CNPJ">
                    <label for="pessoa-est">Inscrição Estadual</label>
                    <input type="text" name="est" placeholder="Inscrição Estadual">
                    <label for="pessoa-mun">Inscrição Municipal</label>
                    <input type="text" name="mun" placeholder="Inscrição Municipal">
                </div>

                <input type="submit" value="Enviar" style="display: none;">
            </form>
            <button id="botao1" type="button">Escolher</button>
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

        $rg = $_POST['rg'];
        $cpf = $_POST['cpf'];
        $titulo = $_POST['titulo'];
        $cnh = $_POST['cnh'];
        $cnpj = $_POST['cnpj'];
        $est = $_POST['est'];
        $mun = $_POST['mun'];

        $sql = "INSERT INTO pessoa_documento(
        pessoa_documento_rg,
        pessoa_documento_cpf,
        pessoa_documento_titulo,
        pessoa_documento_cnh,
        pessoa_documento_cnpj,
        pessoa_documento_inst_est,
        pessoa_documento_inst_mun
        ) VALUES(
        '$rg',
        '$cpf',
        '$titulo',
        '$cnh',
        '$cnpj',
        '$est',
        '$mun'
        );";

        mysqli_query($conn, $sql);

        mysqli_close($conn);
    }

    ?>

    <script src="../_js/main.js"></script>

</body>

</html>