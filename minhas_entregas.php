<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'entregador') {
    header("Location: login.html");
}

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "entregas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$id_entregador = $_SESSION['id_usuario'];
$comando = "SELECT * FROM entregas WHERE id_entregador = $id_entregador";
$stm = $conexao->prepare($comando);
$stm->execute();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Entregas</title>
</head>
<body>
    <p><a href="entregador.php">Entregas Disponíveis</a> | <a href="sair.php">Sair</a></p>
    <h2>Minhas Entregas</h2>

    <table border="1">
        <tr>
            <th>Dimensões (L x A x P)</th>
            <th>Peso</th>
            <th>Sensível</th>
            <th>Status</th>
            <th>Ação</th>
        </tr>
        <?php
        while ($linha = $stm->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $linha['largura'] . " x " . $linha['altura'] . " x " . $linha['profundidade'] . " cm</td>";
            echo "<td>" . $linha['peso'] . " kg</td>";
            echo "<td>" . $linha['sensivel'] . "</td>";
            echo "<td>" . $linha['status'] . "</td>";
            if ($linha['status'] == 'em_rota') {
                echo "<td><a href='finalizar_entrega.php?id=" . $linha['id'] . "'>Marcar como entregue</a></td>";
            } else {
                echo "<td>Concluída</td>";
            }
            echo "</tr>";
        }
        $conexao = null;
        ?>
    </table>
</body>
</html>