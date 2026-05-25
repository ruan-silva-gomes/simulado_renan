<?php
require_once("conexao.php");
session_start();

if (!isset($_SESSION['nome'])) {
    header('Location: login.php');
    exit;
}

// Lógica de Excluir
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    // Deleta movimentações primeiro para evitar erro de FK
    mysqli_query($conn, "DELETE FROM movimentacao WHERE produtos_idprodutos = '$id'");
    $sql = "DELETE FROM produtos WHERE idprodutos = '$id'";
    mysqli_query($conn, $sql);
    header("Location: cadastro_produto.php");
    exit;
}

// Lógica de carregar dados para Editar
$id_edicao = "";
$genero = "";
$peso = "";
$data_validade = "";
$especie = "";
$porte_animal = "";
$marca = "";
$quantidade = "";
$estoque_minimo = "";

if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $sql = "SELECT * FROM produtos WHERE idprodutos = '$id'";
    $query = mysqli_query($conn, $sql);
    if ($linha = mysqli_fetch_assoc($query)) {
        $id_edicao = $linha['idprodutos'];
        $genero = $linha['genero'];
        $peso = $linha['peso'];
        $data_validade = $linha['data_validade'];
        $especie = $linha['especie'];
        $porte_animal = $linha['porte_animal'];
        $marca = $linha['marca'];
        $quantidade = $linha['quantidade'];
        $estoque_minimo = $linha['estoque_minimo'];
    }
}

// Lógica de Salvar (Inserir ou Editar)
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $genero = $_POST['genero'];
    $peso = $_POST['peso'];
    $data_validade = $_POST['data_validade'];
    $especie = $_POST['especie'];
    $porte_animal = $_POST['porte_animal'];
    $marca = $_POST['marca'];
    $quantidade = $_POST['quantidade'];
    $estoque_minimo = $_POST['estoque_minimo'];
    $id_produto = $_POST['id_produto'];

    // Validação básica
    if (empty($genero) || empty($peso) || empty($data_validade) || empty($especie) || empty($porte_animal) || empty($marca) || $quantidade === "" || $estoque_minimo === "") {
        echo "<script>alert('Todos os campos sao obrigatorios!');</script>";
    } else {
        if ($id_produto != "") {
            // Editar
            $sql = "UPDATE produtos SET 
                genero = '$genero',
                peso = '$peso',
                data_validade = '$data_validade',
                especie = '$especie',
                porte_animal = '$porte_animal',
                marca = '$marca',
                quantidade = '$quantidade',
                estoque_minimo = '$estoque_minimo'
                WHERE idprodutos = '$id_produto'";
            mysqli_query($conn, $sql);
            header("Location: cadastro_produto.php");
            exit;
        } else {
            // Inserir
            $sql = "INSERT INTO produtos (
                genero,
                peso, 
                data_validade,
                especie,
                porte_animal, 
                marca, 
                quantidade,
                estoque_minimo
            )
            VALUES (
                '$genero',
                '$peso', 
                '$data_validade',
                '$especie',
                '$porte_animal',
                '$marca', 
                '$quantidade',
                '$estoque_minimo'
            );";
            mysqli_query($conn, $sql);
            header("Location: cadastro_produto.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro produto</title>
</head>

<body>
    
    <a href="dasboard.php">Voltar para o Dashboard</a>
    <h1>Cadastro produtos</h1>
    <form method="post" onsubmit="return validar();">
        <input type="hidden" name="id_produto" value="<?php echo $id_edicao; ?>">
        <input type="text" placeholder="genero" name="genero" id="genero" value="<?php echo $genero; ?>" required><br><br>
        <input type="text" placeholder="peso" name="peso" id="peso" value="<?php echo $peso; ?>" required><br><br>
        <input type="date" placeholder="data_validade" name="data_validade" id="data_validade" value="<?php echo $data_validade; ?>" required><br><br>
        <input type="text" placeholder="especie" name="especie" id="especie" value="<?php echo $especie; ?>" required><br><br>
        <input type="text" placeholder="porte_animal" name="porte_animal" id="porte_animal" value="<?php echo $porte_animal; ?>" required><br><br>
        <input type="text" placeholder="marca" name="marca" id="marca" value="<?php echo $marca; ?>" required><br><br>
        <input type="number" placeholder="quantidade" name="quantidade" id="quantidade" value="<?php echo $quantidade; ?>" required><br><br>
        <input type="number" placeholder="estoque_minimo" name="estoque_minimo" id="estoque_minimo" value="<?php echo $estoque_minimo; ?>" required><br><br>
        <input type="submit" value="Salvar">
        <?php if ($id_edicao != ""): ?>
            <a href="cadastro_produto.php">Cancelar Edição</a>
        <?php endif; ?>
    </form>

    <hr>
    <h2>Buscar Produtos</h2>
    <form method="GET">
        <input type="text" name="busca" placeholder="Digite o termo de busca">
        <input type="submit" value="Buscar">
        <a href="cadastro_produto.php">Limpar</a>
    </form>
    <br>

    <script>
        function validar() {
            var genero = document.getElementById('genero').value;
            var peso = document.getElementById('peso').value;
            var data = document.getElementById('data_validade').value;
            var especie = document.getElementById('especie').value;
            var porte = document.getElementById('porte_animal').value;
            var marca = document.getElementById('marca').value;
            var quant = document.getElementById('quantidade').value;
            var min = document.getElementById('estoque_minimo').value;

            if (genero == "" || peso == "" || data == "" || especie == "" || porte == "" || marca == "" || quant == "" || min == "") {
                alert("Por favor, preencha todos os campos!");
                return false;
            }
            if (quant < 0 || min < 0) {
                alert("Valores de quantidade e estoque mínimo não podem ser negativos!");
                return false;
            }
            return true;
        }
    </script>
</body>

</html>

<?php
echo "<table border=1>";
echo "<tr>";
echo "<th>ID</th>";
echo "<th>Genero</th>";
echo "<th>Peso</th>";
echo "<th>Data Validade</th>";
echo "<th>Especie</th>";
echo "<th>Porte Animal</th>";
echo "<th>marca</th>";
echo "<th>quatidade do Produto</th>";
echo "<th>Estoque Minimo</th>";
echo "<th>Acoes</th>";
echo "</tr>";

$sql = "SELECT * FROM produtos";
if (isset($_GET['busca']) && $_GET['busca'] != "") {
    $busca = $_GET['busca'];
    $sql = "SELECT * FROM produtos WHERE genero LIKE '%$busca%' OR marca LIKE '%$busca%' OR especie LIKE '%$busca%'";
}

$resultado = mysqli_query($conn, $sql);
while ($linha = mysqli_fetch_assoc($resultado)) {
    echo "<tr>";
    echo "<td>{$linha['idprodutos']}</td>";
    echo "<td>{$linha['genero']}</td>";
    echo "<td>{$linha['peso']}</td>";
    echo "<td>{$linha['data_validade']}</td>";
    echo "<td>{$linha['especie']}</td>";
    echo "<td>{$linha['porte_animal']}</td>";
    echo "<td>{$linha['marca']}</td>";
    echo "<td>{$linha['quantidade']}</td>";
    echo "<td>{$linha['estoque_minimo']}</td>";
    echo "<td>
            <a href='cadastro_produto.php?editar={$linha['idprodutos']}'>Editar</a> | 
            <a href='cadastro_produto.php?excluir={$linha['idprodutos']}' onclick=\"return confirm('Confirmar exclusao?');\">Excluir</a>
          </td>";
    echo "</tr>";
}
echo "</table>";
?>