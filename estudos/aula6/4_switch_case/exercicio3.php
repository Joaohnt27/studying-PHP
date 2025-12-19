<?php

$valorProduto = 100;
$categoria = "eletronicos";
$descEletronicos = 10;
$descVestuario = 20;
$descAlimentos = 5;

function calcularDesconto($valorProduto, $categoria, $descVestuario, $descEletronicos, $descAlimentos) {
    if ($categoria == "eletronicos") {
        $valorDesconto = $valorProduto * ($descEletronicos / 100);
        $valorFinal = $valorProduto - $valorDesconto;
        echo "O valor do produto eletronico é: " . $valorProduto . ". Com o desconto de 10% fica: " . $valorFinal;
    } else if ($categoria == "vestuario") {
        $valorDesconto = $valorProduto * ($descVestuario / 100);
        $valorFinal = $valorProduto - $valorDesconto;
        echo "O valor do produto de vestuário é: " .  $valorProduto . ". Com o desconto fica: " . $valorFinal;
    } else if ($categoria == "alimentos") {
        $valorDesconto = $valorProduto * ($descAlimentos / 100);
        $valorFinal = $valorProduto - $valorDesconto;
        echo "O valor do produto de alimento é: ". $valorProduto . ". Com o desconto fica: " . $valorFinal;
    }
}

calcularDesconto($valorProduto, $categoria, $descVestuario, $descEletronicos, $descAlimentos);
