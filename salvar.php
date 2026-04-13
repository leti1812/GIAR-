<?php
session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}

include "config.php";

$tema = $_POST["tema"];
$texto = $_POST["texto"];
$data = date("Y-m-d H:i:s");


// 🔎 1️⃣ Verifica se o tema já existe
$sql_verifica = "SELECT id_tema FROM temas WHERE titulo='$tema'";
$result_verifica = mysqli_query($conn,$sql_verifica);

if(mysqli_num_rows($result_verifica) > 0){

    // Tema já existe
    $dados = mysqli_fetch_array($result_verifica);
    $id_tema = $dados["id_tema"];

}else{

    // Cria novo tema
    $sql_novo = "INSERT INTO temas (titulo) VALUES ('$tema')";
    mysqli_query($conn,$sql_novo);

    $id_tema = mysqli_insert_id($conn);
}


// 🔎 2️⃣ Pega id do usuário logado
$usuario = $_SESSION["usuario"];

$sql_usuario = "SELECT id_usuario FROM usuarios WHERE nome='$usuario'";
$result_usuario = mysqli_query($conn,$sql_usuario);
$dados_usuario = mysqli_fetch_array($result_usuario);
$id_usuario = $dados_usuario["id_usuario"];


// 💾 3️⃣ Salva redação
$sql = "INSERT INTO redacoes (id_usuario, id_tema, texto, data)
VALUES ('$id_usuario','$id_tema','$texto','$data')";

if(mysqli_query($conn,$sql)){
    header("Location:listar.php");
}else{
    echo "Erro ao salvar";
}
?>