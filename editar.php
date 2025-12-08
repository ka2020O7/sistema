<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = $_GET['id'];

// Processamento POST movido para antes da consulta

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];

 // Validação de campos vazios  
    if (empty($nome) || empty($cpf)) {
        $_SESSION['erro'] = 'Nome e CPF são obrigatórios!';
        header("Location: editar.php?id=$id");
        exit;
    }

// Prepared Statement + Correção da inversão de nome/cpf
    $sql_update = "UPDATE clientes SET nome = ?, cpf = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql_update);
   
    mysqli_stmt_bind_param($stmt, "ssi", $nome, $cpf, $id);

// Mensagens de feedback
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['msg'] = 'Cliente atualizado com sucesso!';
    } else {
        $_SESSION['erro'] = 'Erro ao atualizar cliente.';
    }

    header('Location: index.php');
    exit;
}

//Prepared Statement no SELECT

$sql = "SELECT * FROM clientes WHERE id = ?";
$stmt_get = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt_get, "i", $id);
mysqli_stmt_execute($stmt_get);
$result = mysqli_stmt_get_result($stmt_get);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die('Cliente não encontrado');
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Editar Cliente</title>
</head>
<body>
  <h1>Editar</h1>

  <?php
    if (isset($_SESSION['erro'])) {
        echo '<p style="color:red;">' . $_SESSION['erro'] . '</p>';
        unset($_SESSION['erro']);
    }
  ?>

  <form method="post">
    <label>Nome:<br><input type="text" name="nome" value="<?php echo htmlspecialchars($row['nome']); ?>"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" value="<?php echo htmlspecialchars($row['cpf']); ?>"></label><br><br>
    <button type="submit">Atualizar</button>
  </form>
  <p><a href="index.php">Voltar</a></p>
</body>
</html>
