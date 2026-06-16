```php
<?php
$pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 'login';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistema PHP</title>
</head>
<body>

<?php


if ($pagina == 'login') {
?>
    <h2>Login</h2>

    <form method="POST" action="?pagina=validar">
        Usuário:
        <input type="text" name="usuario"><br><br>

        Senha:
        <input type="password" name="senha"><br><br>

        <button type="submit">Entrar</button>
    </form>

<?php
}


elseif ($pagina == 'validar') {

    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    if ($usuario == "admin" && $senha == "1234") {
        header("Location: ?pagina=home");
        exit();
    } else {
        echo "<h2>Usuário ou senha incorretos!</h2>";
        echo "<a href='?pagina=login'>Voltar</a>";
    }
}


elseif ($pagina == 'home') {
?>
    <h1>Painel do Sistema</h1>

    <a href="?pagina=produtos">Produtos</a><br><br>

    <a href="?pagina=busca">Buscar Produto</a><br><br>

    <a href="?pagina=cadastro">Cadastrar Usuário</a>

<?php
}


elseif ($pagina == 'produtos') {
?>
    <h2>Cadastro de Produto</h2>

    <form method="GET">
        <input type="hidden" name="pagina" value="resultado">

        Nome:
        <input type="text" name="nome"><br><br>

        Código:
        <input type="text" name="codigo"><br><br>

        Valor:
        <input type="text" name="valor"><br><br>

        Setor:
        <input type="text" name="setor"><br><br>

        Quantidade:
        <input type="number" name="quantidade"><br><br>

        URL da Imagem:
        <input type="text" name="imagem"><br><br>

        <button type="submit">Enviar</button>
    </form>

<?php
}


elseif ($pagina == 'resultado') {

    echo "<h2>Dados do Produto</h2>";

    echo "Nome: " . $_GET['nome'] . "<br>";
    echo "Código: " . $_GET['codigo'] . "<br>";
    echo "Valor: R$ " . $_GET['valor'] . "<br>";
    echo "Setor: " . $_GET['setor'] . "<br>";
    echo "Quantidade: " . $_GET['quantidade'] . "<br><br>";

    echo "<img src='" . $_GET['imagem'] . "' width='200'>";
}


elseif ($pagina == 'busca') {
?>
    <h2>Buscar Produto por ID</h2>

    <form method="GET">
        <input type="hidden" name="pagina" value="busca">

        ID:
        <input type="number" name="id">

        <button type="submit">Buscar</button>
    </form>

    <hr>

<?php

    if (isset($_GET['id'])) {

        $id = $_GET['id'];

        if ($id == 1) {

            echo "<h3>Notebook</h3>";
            echo "Valor: R$ 3500,00<br><br>";
            echo "<img src='https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400' width='200'>";

        } elseif ($id == 2) {

            echo "<h3>Smartphone</h3>";
            echo "Valor: R$ 2000,00<br><br>";
            echo "<img src='https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400' width='200'>";

        } else {

            echo "<h3>Produto não encontrado!</h3>";

        }
    }
}


elseif ($pagina == 'cadastro') {
?>
    <h2>Cadastro de Usuário</h2>

    <form method="POST" action="?pagina=salvar">

        Nome:
        <input type="text" name="nome"><br><br>

        Email:
        <input type="email" name="email"><br><br>

        <button type="submit">Cadastrar</button>

    </form>

<?php
}


elseif ($pagina == 'salvar') {

    $nome = $_POST['nome'];
    $email = $_POST['email'];

    echo "<h2>Usuário cadastrado com sucesso!</h2>";

    echo "Nome: $nome <br>";
    echo "Email: $email <br><br>";

    echo "Os dados foram enviados utilizando POST.<br>";
    echo "O método POST não mostra os dados na URL.";
}

?>

</body>
</html>
```
