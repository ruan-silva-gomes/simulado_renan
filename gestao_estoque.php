<?php
session_start();
require_once("conexao.php");

if (!isset($_SESSION['nome'])) {
    header('Location: login.php');
    exit;
}

// Pegar ID do usuário
if (isset($_SESSION['idusuario'])) {
    $idusuario = $_SESSION['idusuario'];
} else {
    $user_name = $_SESSION['nome'];
    $user_query = mysqli_query($conn, "SELECT idusuario FROM usuario WHERE usuario_nome = '$user_name' OR email = '$user_name' LIMIT 1;");
    if ($user_query && mysqli_num_rows($user_query) > 0) {
        $user_data = mysqli_fetch_assoc($user_query);
        $idusuario = $user_data['idusuario'];
    } else {
        $idusuario = 1;
    }
}

// Processar movimentação
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idproduto = $_POST['idproduto'];
    $tipo = $_POST['tipo'];
    $quantidade = intval($_POST['quantidade']);
    $data_mov = $_POST['data_movimentacao'];

    if ($idproduto != "" && $tipo != "" && $quantidade > 0 && $data_mov != "") {
        // Buscar produto
        $prod_query = mysqli_query($conn, "SELECT * FROM produtos WHERE idprodutos = '$idproduto'");
        if ($produto = mysqli_fetch_assoc($prod_query)) {
            $quant_atual = intval($produto['quantidade']);
            $minimo = intval($produto['estoque_minimo']);
            $nome_produto = $produto['genero'];

            if ($tipo == 'saida') {
                if ($quant_atual < $quantidade) {
                    echo "<script>alert('Erro: Quantidade de saida superior ao estoque disponivel!');</script>";
                } else {
                    $nova_quantidade = $quant_atual - $quantidade;

                    // Alerta estoque mínimo
                    if ($nova_quantidade < $minimo) {
                        echo "<script>alert('ATENCAO: O estoque de {$nome_produto} ficou abaixo do minimo!');</script>";
                    }

                    // Inserir movimentação
                    $sql_mov = "INSERT INTO movimentacao (entrada, saida, usuario_idusuario, produtos_idprodutos, data_movimentacao) 
                                VALUES ('0', '$quantidade', '$idusuario', '$idproduto', '$data_mov')";
                    mysqli_query($conn, $sql_mov);

                    // Atualizar estoque
                    mysqli_query($conn, "UPDATE produtos SET quantidade = '$nova_quantidade' WHERE idprodutos = '$idproduto'");
                    header("Location: gestao_estoque.php");
                    exit;
                }
            } else if ($tipo == 'entrada') {
                $nova_whitespace = $quant_atual + $quantidade;

                // Inserir movimentação
                $sql_mov = "INSERT INTO movimentacao (entrada, saida, usuario_idusuario, produtos_idprodutos, data_movimentacao) 
                            VALUES ('$quantidade', '0', '$idusuario', '$idproduto', '$data_mov')";
                mysqli_query($conn, $sql_mov);

                // Atualizar estoque
                mysqli_query($conn, "UPDATE produtos SET quantidade = '$nova_whitespace' WHERE idprodutos = '$idproduto'");
                header("Location: gestao_estoque.php");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Estoque</title>
</head>
<body>
    <a href="dasboard.php">Voltar para o Dashboard</a>
    <h1>Gestão de Estoque</h1>

    <form method="POST" id="form-movimentacao">
        <label>Produto:</label><br>
        <select name="idproduto" id="idproduto" required>
            <option value="">Selecione...</option>
            <?php
            $prod_res = mysqli_query($conn, "SELECT * FROM produtos ORDER BY genero ASC");
            while ($prod = mysqli_fetch_assoc($prod_res)) {
                echo "<option value='{$prod['idprodutos']}' data-atual='{$prod['quantidade']}'>{$prod['genero']} (Estoque: {$prod['quantidade']} | Minimo: {$prod['estoque_minimo']})</option>";
            }
            ?>
        </select><br><br>

        <label>Tipo de Movimentação:</label><br>
        <input type="radio" name="tipo" value="entrada" checked> Entrada<br>
        <input type="radio" name="tipo" value="saida"> Saída<br><br>

        <label>Quantidade:</label><br>
        <input type="number" name="quantidade" id="quantidade" min="1" required><br><br>

        <label>Data:</label><br>
        <input type="date" name="data_movimentacao" value="<?php echo date('Y-m-d'); ?>" required><br><br>

        <input type="submit" value="Registrar Operação">
    </form>

    <hr>
    <h2>Histórico de Movimentações</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Data</th>
            <th>Produto</th>
            <th>Tipo</th>
            <th>Quantidade</th>
            <th>Responsável</th>
        </tr>
        <?php
        $mov_res = mysqli_query($conn, "SELECT m.*, p.genero as produto_nome, COALESCE(u.usuario_nome, u.email) as func_nome 
                                        FROM movimentacao m 
                                        JOIN produtos p ON m.produtos_idprodutos = p.idprodutos
                                        JOIN usuario u ON m.usuario_idusuario = u.idusuario
                                        ORDER BY m.idmovimentacao DESC");
        while ($mov = mysqli_fetch_assoc($mov_res)) {
            $tipo_mov = intval($mov['entrada']) > 0 ? "Entrada" : "Saída";
            $qtd_mov = intval($mov['entrada']) > 0 ? $mov['entrada'] : $mov['saida'];
            echo "<tr>";
            echo "<td>{$mov['idmovimentacao']}</td>";
            echo "<td>{$mov['data_movimentacao']}</td>";
            echo "<td>{$mov['produto_nome']}</td>";
            echo "<td>{$tipo_mov}</td>";
            echo "<td>{$qtd_mov}</td>";
            echo "<td>{$mov['func_nome']}</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <script>
        document.getElementById('form-movimentacao').addEventListener('submit', function(e) {
            const select = document.getElementById('idproduto');
            const selectedOption = select.options[select.selectedIndex];
            const quantidade = parseInt(document.getElementById('quantidade').value);
            const tipo = document.querySelector('input[name="tipo"]:checked').value;
            
            if (tipo === 'saida') {
                const estoqueAtual = parseInt(selectedOption.getAttribute('data-atual'));
                if (quantidade > estoqueAtual) {
                    alert('Erro: A quantidade de saída informada é maior do que o estoque disponível (' + estoqueAtual + ').');
                    e.preventDefault();
                }
            }
        });
    </script>
</body>
</html>
