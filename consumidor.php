<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] != 'consumidor') {
    header("Location: login.html");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Consumidor</title>
</head>
<body>
    <p>Olá, <?php echo $_SESSION['nome']; ?>! | <a href="minhas_solicitacoes.php">Minhas Solicitações</a> | <a href="sair.php">Sair</a></p>

    <h2>Solicitar Nova Entrega</h2>
    <form action="salvar_entrega.php" method="POST">
        <label for="">Largura (cm):</label><br>
        <input type="text" name="largura"><br><br>

        <label for="">Altura (cm):</label><br>
        <input type="text" name="altura"><br><br>

        <label for="">Profundidade (cm):</label><br>
        <input type="text" name="profundidade"><br><br>

        <label for="">Peso (kg):</label><br>
        <input type="text" name="peso"><br><br>

        <label for="">Conteúdo sensível?</label><br>
        <input type="radio" name="sensivel" value="sim"> Sim
        <input type="radio" name="sensivel" value="nao"> Não<br><br>

        <input type="submit" value="Solicitar Entrega">
    </form>
</body>
</html>