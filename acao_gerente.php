<?php
session_start();

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "entregas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$id = $_GET['id'];
$acao = $_GET['acao'];

if ($acao == "cancelar") {
    $comando = "UPDATE entregas SET status = 'cancelada' WHERE id = $id";
    $conexao->exec($comando);
} else if ($acao == "excluir") {
    $comando = "DELETE FROM entregas WHERE id = $id";
    $conexao->exec($comando);
}

$conexao = null;
header("Location: gerente.php");
?>