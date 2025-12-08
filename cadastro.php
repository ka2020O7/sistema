<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf']; 

   
    if (empty($nome) || empty($cpf)) {
        $_SESSION['erro'] = 'Nome e CPF são obrigatórios!';
    } else {

// Verificação se o CPF já está cadastrado no banco     
        $sql_check = "SELECT id FROM clientes WHERE cpf = ?";
        $stmt_check = mysqli_prepare($conn, $sql_check);
        mysqli_stmt_bind_param($stmt_check, "s", $cpf);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) > 0) {
            $_SESSION['erro'] = 'Este CPF já está cadastrado!';
        } else {

// Prepared Statement para inserção segura (proteção contra SQL Injection)
            $sql = "INSERT INTO clientes (nome, cpf) VALUES (?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            
            mysqli_stmt_bind_param($stmt, "ss", $nome, $cpf);
           
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['msg'] = 'Cliente cadastrado com sucesso!';
            } else {
                $_SESSION['erro'] = 'Erro ao cadastrar cliente.';
            }
        }
        mysqli_stmt_close($stmt_check);
    }
    
    
    if (isset($_SESSION['erro'])) {
        header('Location: cadastro.php');
    } else {
        header('Location: index.php');
    }
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cadastro</title>
</head>
<body>
  <h1>Cadastrar Cliente</h1>

  <?php
   
    if (isset($_SESSION['erro'])) {
        echo '<p style="color:red;">' . $_SESSION['erro'] . '</p>';
        unset($_SESSION['erro']);
    }
  ?>

  <form method="post">
    <label>Nome:<br><input type="text" name="nome"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf"></label><br><br>
    <button type="submit">Salvar</button>
  </form>

  <p><a href="index.php">Voltar</a></p>
</body>
</html>
