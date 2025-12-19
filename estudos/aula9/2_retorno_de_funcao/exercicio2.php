<?php

// Criando e automatizando o array
$arr = [];
for ($i = 0; $i <= 20; $i++){
    array_push($arr, $i);
}

function arrayMaiorQueSete($array){
    $arrayRetorno = [];

    for($j = 0; $j < count($array); $j++) {
        if($array[$j] > 7) {
            array_push($arrayRetorno, $array[$j]); // Inserindo os valores no novo array
        }
    }
    return $arrayRetorno;
}

$novoArray = arrayMaiorQueSete($arr);
print_r($novoArray);
?>