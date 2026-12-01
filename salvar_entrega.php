<?php
session_start();

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "entregas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$id_consumidor = $_SESSION['id_usuario'];
$largura = $_POST['largura'];
$altura = $_POST['altura'];
$profundidade = $_POST['profundidade'];
$peso = $_POST['peso'];
$sensivel = $_POST['sensivel'];

$comando = "INSERT INTO entregas (id_consumidor, id_entregador, largura, altura, profundidade, peso, sensivel, status) 
            VALUES ($id_consumidor, NULL, $largura, $altura, $profundidade, $peso, '$sensivel', 'disponivel')";

$linhas = $conexao->exec($comando);

if ($linhas > 0) {
    echo "Entrega solicitada com sucesso!<br><br>";
    echo "<a href='minhas_solicitacoes.php'>Acompanhar minhas solicitações</a>";
} else {
    echo "Erro ao solicitar entrega!";
}

$conexao = null;
?>