<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "manutencao";

// Alteraçao para host 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>
