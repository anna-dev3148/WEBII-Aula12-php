<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'gerente') {
    header("Location: login.html");
}

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "entregas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$filtro = "todos";
if (isset($_GET['status'])) {
    $filtro = $_GET['status'];
}

if ($filtro == "todos") {
    $comando = "SELECT * FROM entregas";
} else {
    $comando = "SELECT * FROM entregas WHERE status = '$filtro'";
}

$stm = $conexao->prepare($comando);
$stm->execute();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Gerente</title>
</head>
<body>
    <p>Painel Administrativo (<?php echo $_SESSION['nome']; ?>) | <a href="sair.php">Sair</a></p>
    <h2>Todas as Entregas</h2>

    <form action="gerente.php" method="GET">
        <label for="">Filtrar por status:</label>
        <input type="radio" name="status" value="todos"> Todos
        <input type="radio" name="status" value="disponivel"> Disponível
        <input type="radio" name="status" value="em_rota"> Em rota
        <input type="radio" name="status" value="entregue"> Entregue
        <input type="radio" name="status" value="cancelada"> Cancelada
        <input type="submit" value="Filtrar">
    </form>
    <br>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>ID Consumidor</th>
            <th>ID Entregador</th>
            <th>Dimensões (L x A x P)</th>
            <th>Peso</th>
            <th>Sensível</th>
            <th>Status</th>
            <th>Gerenciar</th>
        </tr>
        <?php
        while ($linha = $stm->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $linha['id'] . "</td>";
            echo "<td>" . $linha['id_consumidor'] . "</td>";
            echo "<td>" . $linha['id_entregador'] . "</td>";
            echo "<td>" . $linha['largura'] . " x " . $linha['altura'] . " x " . $linha['profundidade'] . " cm</td>";
            echo "<td>" . $linha['peso'] . " kg</td>";
            echo "<td>" . $linha['sensivel'] . "</td>";
            echo "<td>" . $linha['status'] . "</td>";
            echo "<td>
                    <a href='acao_gerente.php?id=" . $linha['id'] . "&acao=cancelar'>Cancelar</a> | 
                    <a href='acao_gerente.php?id=" . $linha['id'] . "&acao=excluir'>Excluir</a>
                  </td>";
            echo "</tr>";
        }
        $conexao = null;
        ?>
    </table>
</body>
</html>