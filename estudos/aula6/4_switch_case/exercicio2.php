<?php

$idade = 18;
$maiorIdade = 18;
$acesso = false;

function verificarAcesso ($idade, $maiorIdade, $acesso) {
    if ($idade >= $maiorIdade && $acesso == true) {
        echo "Acesso autorizado. <br>";
    } else if ($idade < $maiorIdade) {
        echo "Acesso negado. Idade minima requerida de 18 anos. <br>";
    } else if ($idade >= $maiorIdade && $acesso == false) {
        echo "Acesso negado. Autorização necessária. <br>";
    }
}

verificarAcesso($idade, $maiorIdade, $acesso);
