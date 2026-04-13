<?php

session_start();

include "config.php";

$nome = $_POST["nome"];
$senha = $_POST["senha"];

$sql = "SELECT * FROM usuarios
WHERE nome='$nome'
AND senha='$senha'";

$resultado = mysqli_query($conn,$sql);

if(mysqli_num_rows($resultado)==1){

$_SESSION["usuario"]=$nome;

header("Location:index.php");
exit();

}else{

echo "Login inválido";

}

?>