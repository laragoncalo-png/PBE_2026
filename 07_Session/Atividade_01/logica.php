<?php
session_start();

$_SESSION["usuario"] = "Lara Dias";
$_SESSION["plano"] = "Premium";

echo "<h2>Primeiro PRINT</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

$_SESSION["playlist"] = [
    [
        "musica" => "Sunshine",
        "artista" => "Delacruz",
        "duracao" => 3.59
    ],
    [
        "musica" => "Poesia Acústica #2: Sobre Nós",
        "artista" => "Delacruz",
        "duracao" => 7.51
    ],
    [
        "musica" => "Cigana",
        "artista" => "Delacruz",
        "duracao" => 4.25
    ]
];

// Segundo PRINT
echo "<h2>Segundo PRINT</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Remover a música da posição 1
unset($_SESSION["playlist"][1]);

// Terceiro PRINT
echo "<h2>Terceiro PRINT</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Link para o relatório
echo '<a href="view_relatorio.php">Ver relatório</a>';

?>