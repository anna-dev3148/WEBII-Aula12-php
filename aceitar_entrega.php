<?php
session_start();

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "entregas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$id_entrega = $_POST['id_entrega'];
$id_entregador = $_SESSION['id_usuario'];

$comando = "UPDATE entregas SET id_entregador = $id_entregador, status = 'em_rota' WHERE id = $id_entrega";
$conexao->exec($comando);
$conexao = null;

header("Location: minhas_entregas.php");
?>