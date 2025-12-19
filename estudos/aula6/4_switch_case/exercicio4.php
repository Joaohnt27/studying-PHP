<?php

$categoria = "alimentos";

function calcularDesconto($categoria) {
    if ($categoria == "eletronicos") {
        echo "Essa categoria é de produtos eletrônicos. <br>";
    } else if ($categoria == "vestuario") {
        echo "Essa categoria é de produtos de vestuário. <br>";
    } else if ($categoria == "alimentos") {
        echo "Essa categoria é de produtos alimentícios. <br>";
    } else {
        echo "Categoria desconhecida. <br>";
    }
}

calcularDesconto($categoria);
