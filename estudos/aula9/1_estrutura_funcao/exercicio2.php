<?php

function multiplicarNumeros($a = 5, $b = 7, $c = 2) {
    $resultado = $a * $b * $c;
    echo $resultado . "<br>";;
}

function exibirNome($nome = "João Henrique", $sobrenome = "Nazar Tavares") {
    $nomeCompleto = $nome . " " . $sobrenome;
    echo $nomeCompleto . "<br>";
}

function velocidadeMaxima($vel) {
    echo "O carro atinge a velocidade máxima de: $vel km/h. <br>";
}

function saudacao($nome, $idade){
    echo "Olá, eu sou o $nome e tenho $idade anos. <br>";
}

function isEven($a) {
    if ($a % 2 == 0) {
        echo "Esse número é par. <br>";
    } else {
        echo "Esse número é ímpar. <br>";
    }
}

multiplicarNumeros();
exibirNome();
velocidadeMaxima(200);
velocidadeMaxima(350);
saudacao("João Henrique", 21);
isEven(9);
isEven(10);
?>