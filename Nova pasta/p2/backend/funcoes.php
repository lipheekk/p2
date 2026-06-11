<?php

function conectarBD() {
    return new PDO(
        "mysql:host=localhost;dbname=futebol",
        "root",
        ""
    );
}

function inserirJogador($nome, $nacionalidade, $posicao) {

    $pdo = conectarBD();

    $sql = "INSERT INTO jogadores (nome, nacionalidade, posicao)
            VALUES (:nome, :nacionalidade, :posicao)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':nome' => $nome,
        ':nacionalidade' => $nacionalidade,
        ':posicao' => $posicao
    ]);
}

function listarJogadores() {

    $pdo = conectarBD();

    $sql = "SELECT * FROM jogadores ORDER BY nome";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>