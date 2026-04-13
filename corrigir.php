<?php

$texto = $_POST["texto"];

// CONTAR PALAVRAS
$palavras = str_word_count($texto);

// CONTAR PARÁGRAFOS
$paragrafos = substr_count($texto, "\n") + 1;

// DETECTAR CONECTIVOS
$conectivos_lista = [
"portanto","além disso","porém","contudo",
"assim","dessa forma","entretanto","logo"
];

$conectivos_encontrados = 0;

foreach($conectivos_lista as $c){
    if(stripos($texto,$c) !== false){
        $conectivos_encontrados++;
    }
}

// NOTA ESTRUTURA
$nota_estrutura = 0;

if($palavras >= 200) $nota_estrutura += 200;
if($paragrafos >= 4) $nota_estrutura += 200;
if($conectivos_encontrados >= 2) $nota_estrutura += 200;

?>