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

$comando = "SELECT * FROM entregas WHERE status = 'disponivel'";
$stm = $conexao->prepare($comando);
$stm->execute();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Entregas Disponíveis</title>
</head>
<body>
    <p>Olá, <?php echo $_SESSION['nome']; ?>! | <a href="minhas_entregas.php">Minhas Entregas</a> | <a href="sair.php">Sair</a></p>
    <h2>Entregas Disponíveis</h2>

    <table border="1">
        <tr>
            <th>Dimensões (L x A x P)</th>
            <th>Peso</th>
            <th>Aviso</th>
            <th>Ação</th>
        </tr>
        <?php
        while ($linha = $stm->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $linha['largura'] . " x " . $linha['altura'] . " x " . $linha['profundidade'] . " cm</td>";
            echo "<td>" . $linha['peso'] . " kg</td>";
            if ($linha['sensivel'] == 'sim') {
                echo "<td><b style='color: red;'>ALERTA: Conteúdo Sensível!</b></td>";
            } else {
                echo "<td>Normal</td>";
            }
            echo "<td>
                    <form action='aceitar_entrega.php' method='POST'>
                        <input type='hidden' name='id_entrega' value='" . $linha['id'] . "'>
                        <input type='submit' value='Aceitar Entrega'>
                    </form>
                  </td>";
            echo "</tr>";
        }
        $conexao = null;
        ?>
    </table>
</body>
</html>