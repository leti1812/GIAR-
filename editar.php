<?php

include "config.php";

$id=$_GET["id"];

$sql="SELECT * FROM redacoes
WHERE id=$id";

$resultado=mysqli_query($conn,$sql);

$linha=mysqli_fetch_array($resultado);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<link rel="stylesheet" href="estilo.css">

</head>

<body>

<h2>Editar Redação</h2>

<form action="atualizar.php" method="POST">

<input type="hidden" name="id"
value="<?php echo $linha["id"]; ?>">

Tema:<br>

<input type="text" name="tema"
value="<?php echo $linha["tema"]; ?>">

<br><br>

Redação:<br>

<textarea name="texto"><?php
echo $linha["texto"];
?></textarea>

<br><br>

<input type="submit" value="Atualizar">

</form>

</body>

</html>