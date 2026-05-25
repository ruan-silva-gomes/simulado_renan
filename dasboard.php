<?php

session_start();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <?php
    if (!isset($_SESSION['nome'])) {
        header('Location: login.php');
        exit;
    }
    ?>
</head>

<body>

    <header>

        <ul>
            <li>
                <?php
                echo "<h1> Olá, " . $_SESSION['nome']  . "</h1>";
                ?>
            </li>
            <li>
                <form action="logout.php">
                    <input type="submit" value="logout">
                </form>
            </li>
        </ul>

    </header>
    <main>
        <a href="gestao_estoque.php"><button>Registrar Movimentação</button></a>
        <a href="cadastro_produto.php"><button>Registrar Itens</button></a>
    </main>

</body>

</html>