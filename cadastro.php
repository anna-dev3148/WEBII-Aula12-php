<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "entregas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha_cripto = hash("sha256", $_POST['senha']);
$tipo = $_POST['tipo'];

$comando = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES ('$nome', '$email', '$senha_cripto', '$tipo')";
$linhas = $conexao->exec($comando);

if ($linhas > 0) {
    echo "Usuário cadastrado com sucesso!<br><br>";
    echo "<a href='login.html'>Ir para o login</a>";
} else {
    echo "Erro ao cadastrar usuário!";
}

$conexao = null;
?>