<?php
session_start();

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "entregas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$email = $_POST['email'];
$senha_cripto = hash("sha256", $_POST['senha']);

$comando = "SELECT id, nome, tipo FROM usuarios WHERE email = '$email' AND senha = '$senha_cripto'";
$stm = $conexao->prepare($comando);
$stm->execute();

if ($dados = $stm->fetch(PDO::FETCH_ASSOC)) {
    $_SESSION['id_usuario'] = $dados['id'];
    $_SESSION['nome'] = $dados['nome'];
    $_SESSION['tipo'] = $dados['tipo'];

    if ($dados['tipo'] == 'consumidor') {
        header("Location: consumidor.php");
    } else if ($dados['tipo'] == 'entregador') {
        header("Location: entregador.php");
    } else if ($dados['tipo'] == 'gerente') {
        header("Location: gerente.php");
    }
} else {
    echo "E-mail ou senha incorretos!<br><br>";
    echo "<a href='login.html'>Tentar novamente</a>";
}

$conexao = null;
?>