<?php

if (isset($_SESSION["ultimo"])) {
    echo "Último contato cadastrado: " . $_SESSION["ultimo"];
}

echo "<h1>Agenda de Contatos</h1>";

if (!isset($_SESSION["contatos"]) || count($_SESSION["contatos"]) == 0) {

    echo "Agenda vazia.";

} else {

    echo "<table border='1'>";
    echo "<tr>";
    echo "<th>Posição</th>";
    echo "<th>Nome</th>";
    echo "<th>Telefone</th>";
    echo "<th>Categoria</th>";
    echo "<th>Excluir</th>";
    echo "</tr>";

    $familia = 0;
    $amigos = 0;
    $trabalho = 0;

    foreach ($_SESSION["contatos"] as $posicao => $contato) {

        echo "<tr>";
        echo "<td>" . $posicao . "</td>";
        echo "<td>" . $contato["nome"] . "</td>";
        echo "<td>" . $contato["telefone"] . "</td>";
        echo "<td>" . $contato["categoria"] . "</td>";
        echo "<td><a href='excluir.php?id=" . $posicao . "'>Excluir</a></td>";
        echo "</tr>";

        if ($contato["categoria"] == "Família") {
            $familia++;
        } elseif ($contato["categoria"] == "Amigos") {
            $amigos++;
        } else {
            $trabalho++;
        }

    }

    echo "</table>";

    echo "<br>";

    echo "Total de contatos: " . count($_SESSION["contatos"]);

    echo "<br><br>";

    echo "Família: " . $familia;
    echo "<br>";

    echo "Amigos: " . $amigos;
    echo "<br>";

    echo "Trabalho: " . $trabalho;

}

echo "<br><br>";

echo "<a href='view.php'>Cadastrar outro</a>";

echo "<br><br>";

echo "<a href='limpar.php'>Limpar agenda</a>";

?>