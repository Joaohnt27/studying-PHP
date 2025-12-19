<?php

$arrCarro = ["Marca" => "Lamborghini", "Nome" => "Aventador", "Ano" => 2004];

print_r($arrCarro);
echo"<br>";

$marca = $arrCarro ["Marca"];
$nome = $arrCarro ["Nome"];
echo "O carro é da marca $marca e do modelo $nome.";
?>