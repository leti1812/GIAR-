<?php
session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}

include "config.php";

$id = $_GET["id"];

$sql = "DELETE FROM redacoes WHERE id_redacao='$id'";

if(mysqli_query($conn,$sql)){
    header("Location:listar.php");
}else{
    echo "Erro ao excluir";
}
?>