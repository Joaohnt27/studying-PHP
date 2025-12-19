<?php
$velocidadeCarro = 50;
$velocidadeMax = 40;

if ($velocidadeCarro < $velocidadeMax) {
    echo "Velocidade correta. <br>";
} else if ($velocidadeCarro == $velocidadeMax) {
    echo "Tome cuidado, está no limite <br>";
} else {
    echo "Multado. <br>";
}
?>