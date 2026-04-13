<?php

include "config.php";

$id=$_POST["id"];
$tema=$_POST["tema"];
$texto=$_POST["texto"];

$sql="UPDATE redacoes
SET tema='$tema',
texto='$texto'
WHERE id=$id";

mysqli_query($conn,$sql);

header("Location:index.php");

?>