<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'consumidor') {
    header("Location: login.html");
}

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "entregas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$id_consumidor = $_SESSION['id_usuario'];
$comando = "SELECT * FROM entregas WHERE id_consumidor = $id_consumidor";
$stm = $conexao->prepare($comando);
$stm->execute();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Solicitações</title>
</head>
<body>
    <p><a href="consumidor.php">Nova Solicitação</a> | <a href="sair.php">Sair</a></p>
    <h2>Minhas Solicitações de Entrega</h2>

    <table border="1">
        <tr>
            <th>Dimensões (L x A x P)</th>
            <th>Peso</th>
            <th>Sensível</th>
            <th>Status</th>
            <th>Entregador</th>
        </tr>
        <?php
        while ($linha = $stm->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $linha['largura'] . " x " . $linha['altura'] . " x " . $linha['profundidade'] . " cm</td>";
            echo "<td>" . $linha['peso'] . " kg</td>";
            echo "<td>" . $linha['sensivel'] . "</td>";
            echo "<td>" . $linha['status'] . "</td>";

            if ($linha['id_entregador'] != null) {
                $id_ent = $linha['id_entregador'];
                $comando2 = "SELECT nome FROM usuarios WHERE id = $id_ent";
                $stm2 = $conexao->prepare($comando2);
                $stm2->execute();
                $entregador = $stm2->fetch(PDO::FETCH_ASSOC);
                echo "<td>" . $entregador['nome'] . "</td>";
            } else {
                echo "<td>Aguardando entregador</td>";
            }

            echo "</tr>";
        }
        $conexao = null;
        ?>
    </table>
</body>
</html>