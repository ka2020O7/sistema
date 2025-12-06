<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = $_GET['id'];

$sql = "DELETE FROM clientes WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    
    $_SESSION['msg'] = 'Cliente excluído com sucesso!';
} else {
    $_SESSION['erro'] = 'Erro ao excluir cliente.';
}


header('Location: index.php');
exit;
?>