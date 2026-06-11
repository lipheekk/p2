<?php

require_once "funcoes.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $nacionalidade = $_POST["nacionalidade"];
    $posicao = $_POST["posicao"];

    if (inserirJogador($nome, $nacionalidade, $posicao)) {

        echo "<h2>Jogador registado com sucesso!</h2>";
        echo "<a href='index.html'>Voltar</a>";

    } else {

        echo "Erro ao registar jogador.";

    }
}
?>