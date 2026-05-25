<?php

require_once("conexao.php");

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuario WHERE email = '$email' AND senha = '$senha';";

    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {
        session_start();
        while ($linha = mysqli_fetch_assoc($query)) {
            $_SESSION['nome'] = $linha['usuario_nome'];
            $_SESSION['idusuario'] = $linha['idusuario'];
        }
        header("Location: dasboard.php");
        exit;
    }
    if (mysqli_num_rows($query) < 1) {
        header("Location: login.php?erro");
        exit;
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <?php
    if (isset($_GET['Sucesso'])) {
        echo "<p style='color: white; background-color: green;'>Deu bom o Login</p>";
    }
    if (isset($_GET['erro'])) {
        echo "<p style='color: white; background-color: red;'>Deu ruim o Login</p>";
    }
    ?>
    <form method="POST">
        <input type="text" name="email" placeholder="Email"><br><br>
        <input type="text" name="senha" placeholder="Senha"><br><br>
        <input type="submit" value="Enviar">

    </form>
    
</body>

</html>