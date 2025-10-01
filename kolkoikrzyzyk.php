<?php

$gracz1 = readline("Wpisz imię: ");
$gracz2 = readline("Wpisz imię: ");

$gracze = [$gracz1, $gracz2];
$losowanie = array_rand($gracze);

$kolko = $gracze[$losowanie];
$krzyzyk = $gracze[1 - $losowanie];

echo "Kółkiem gra: $kolko\n";
echo "Krzyżykiem gra: $krzyzyk\n";

$plansza = [
    ['A1', 'B1', 'C1'],
    ['A2', 'B2', 'C2'],
    ['A3', 'B3', 'C3']
];

$mapa = [
    "A1" => [0, 0], "B1" => [0, 1], "C1" => [0, 2],
    "A2" => [1, 0], "B2" => [1, 1], "C2" => [1, 2],
    "A3" => [2, 0], "B3" => [2, 1], "C3" => [2, 2],
];

function drawBoard($plansza)
{
    for ($i = 0; $i < 3; $i++) {
        echo " " . $plansza[$i][0] . " | " . $plansza[$i][1] . " | " . $plansza[$i][2] . PHP_EOL;
        if ($i < 2) echo "---+---+---" . PHP_EOL;
    }
}

function wygrana($plansza)
{
    for ($i = 0; $i < 3; $i++) {
        if ($plansza[$i][0] === $plansza[$i][1] && $plansza[$i][1] === $plansza[$i][2])
            return $plansza[$i][0];
        if ($plansza[0][$i] === $plansza[1][$i] && $plansza[1][$i] === $plansza[2][$i])
            return $plansza[0][$i];
    }
    if ($plansza[0][0] === $plansza[1][1] && $plansza[1][1] === $plansza[2][2])
        return $plansza[0][0];
    if ($plansza[0][2] === $plansza[1][1] && $plansza[1][1] === $plansza[2][0])
        return $plansza[0][2];
    return null;
}

function pelnaPlansza($plansza)
{
    foreach ($plansza as $wiersz) {
        foreach ($wiersz as $pole) {
            if (!($pole === "O" || $pole === "X")) return false;
        }
    }
    return true;
}

drawBoard($plansza);

while (true) {
    $wspolrzedne = readline("$kolko (O), podaj współrzędne: ");
    $wspolrzedne = strtoupper($wspolrzedne);

    if (!isset($mapa[$wspolrzedne])) {
        echo "Nieprawidłowe pole!\n";
        continue;
    }

    list($r, $c) = $mapa[$wspolrzedne];
    if ($plansza[$r][$c] === "O" || $plansza[$r][$c] === "X") {
        echo "Pole $wspolrzedne jest zajęte!\n";
        continue;
    }
    $plansza[$r][$c] = "O";
    drawBoard($plansza);

    $zwyciestwo = wygrana($plansza);
    if ($zwyciestwo) {
        $wygrany = ($zwyciestwo === "O") ? $kolko : $krzyzyk;
        echo "Wygrał $wygrany ($zwyciestwo)!\n";
        break;
    }
    if (pelnaPlansza($plansza)) {
        echo "Remis!\n";
        break;
    }

    $wspolrzedne = readline("$krzyzyk (X), podaj współrzędne: ");
    $wspolrzedne = strtoupper($wspolrzedne);

    if (!isset($mapa[$wspolrzedne])) {
        echo "Nieprawidłowe!\n";
        continue;
    }

    list($r, $c) = $mapa[$wspolrzedne];
    if ($plansza[$r][$c] === "O" || $plansza[$r][$c] === "X") {
        echo "Pole $wspolrzedne jest zajęte!\n";
        continue;
    }
    $plansza[$r][$c] = "X";
    drawBoard($plansza);

    $zwyciestwo = wygrana($plansza);
    
    if ($zwyciestwo) {
    if ($zwyciestwo === "O") {
        $wygrany = $kolko;
    } else {
        $wygrany = $krzyzyk;
    }

    echo "Wygrał $wygrany ($zwyciestwo)!\n";
    break;
}
    if (pelnaPlansza($plansza)) {
        echo "Remis!\n";
        break;
    }
}
