<?php

$a = 5;
$b = 5;

function compararNumeros ($a, $b){
    if ($a > $b) {
        echo "O primeiro número é maior. <br>";
    } else if ($b > $a) {
        echo "O segundo número é maior. <br>";
    } else {
        echo "Os números são iguais. <br>";
    }
}

compararNumeros($a, $b);

