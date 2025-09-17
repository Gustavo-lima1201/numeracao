<?php

$mensagem = '<div class="etapa"><h2>1) Array Inicial</h2>';
$numeros = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10"];

$mensagem .= "<ul>";
$i = 0;
while ($i < count($numeros)) {
    $mensagem .= "<li>{$numeros[$i]}</li>";
    $i++;
}
$mensagem .= "</ul></div>";

// =============================
// Etapa 2: Calcule e exiba a soma de todos os números.
// =============================

$soma = 0;
$i = 0;
while ($i < count($numeros)) {
    $soma += $numeros[$i];
    $i++;
}

$mensagem .= '<div class="etapa"><h2>2) Soma dos Números</h2>';
$mensagem .= "<p>A soma de todos os números é: <strong>{$soma}</strong></p>";
$mensagem .= "</div>";

// =============================
// Etapa 3: Inverta a ordem dos elementos no array e exiba o resultado.
// =============================

$numeros = array_reverse($numeros);
$mensagem .= '<div class="etapa"><h2>3) Números Invertidos</h2>';
$mensagem .= "<ul>";
$i = 0;
while ($i < count($numeros)) {
    $mensagem .= "<li>{$numeros[$i]}</li>";
    $i++;
}
$mensagem .= "</ul></div>";

echo $mensagem;