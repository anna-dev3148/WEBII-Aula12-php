<?php
session_start();

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "entregas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$id_entrega = $_GET['id'];

$comando = "UPDATE entregas SET status = 'entregue' WHERE id = $id_entrega";
$conexao->exec($comando);
$conexao = null;

header("Location: minhas_entregas.php");
?>