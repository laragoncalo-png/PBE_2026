<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório da Playlist</title>
</head>
<body>

    <h1>Relatório da Session</h1>

    <?php
    if (isset($_SESSION["usuario"]) && isset($_SESSION["plano"])) {
        echo "<p>Usuário: " . $_SESSION["usuario"] . "</p>";
        echo "<p>Plano: " . $_SESSION["plano"] . "</p>";
    } else {
        echo "<p>Nenhum usuário guardado na session.</p>";
    }
    ?>

    <h2>Playlist</h2>

    <?php
    if (isset($_SESSION["playlist"])) {

        echo "<p>Total de músicas: " . count($_SESSION["playlist"]) . "</p>";

        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>Posição</th>";
        echo "<th>Música</th>";
        echo "<th>Artista</th>";
        echo "<th>Duração</th>";
        echo "</tr>";

        foreach ($_SESSION["playlist"] as $posicao => $musica) {
            echo "<tr>";
            echo "<td>" . ($posicao + 1) . "</td>";
            echo "<td>" . $musica["musica"] . "</td>";
            echo "<td>" . $musica["artista"] . "</td>";
            echo "<td>" . $musica["duracao"] . "</td>";
            echo "</tr>";
        }

        echo "</table>";

    } else {
        echo "<p>Playlist vazia.</p>";
    }
    ?>

    <br>

    <a href="logica.php">Rodar o logica.php de novo</a>

</body>
</html>