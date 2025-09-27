<?php
    $nome = $_GET['nome'];
    $pVinte = $_GET['pVinte'];
    $pPareggiate = $_GET['pPareggiate'];
    $pPerse = $_GET['pPerse'];
    $punteggio = (3 * $pVinte) + (1 * $pPareggiate);
    $pGiocate = $pVinte + $pPareggiate + $pPerse;

    $nome2 = $_GET['nome2'];
    $pVinte2 = $_GET['pVinte2'];
    $pPareggiate2 = $_GET['pPareggiate2'];
    $pPerse2 = $_GET['pPerse2'];
    $punteggio2 = (3 * $pVinte2) + (1 * $pPareggiate2);
    $pGiocate2 = $pVinte2 + $pPareggiate2 + $pPerse2;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>classifica_squadre</title>
</head>
<body>
    <?php
        echo "CLASSIFICA SQUADRE";
        echo "<br>";
        echo "<br>";
        if($punteggio > $punteggio2){
            echo "Squadra Vincente: " . $nome . " con " . $punteggio . " punti!";
            echo "<br>";
            echo "Squadra Perdente: " . $nome2 . " con " . $punteggio2 . " punti.";
            if($pGiocate > $pGiocate2){
                echo "<br>";
                echo "<br>";
                echo "Le squadre hanno giocato un numero di partite diverso!";
            }
        } else if($punteggio < $punteggio2) {
            echo "Squadra Vincente: " . $nome2 . " con " . $punteggio2 . " punti!";
            echo "<br>";
            echo "Squadra Perdente: " . $nome . " con " . $punteggio . " punti.";
            if($pGiocate > $pGiocate2){
                echo "<br>";
                echo "<br>";
                echo "Le squadre hanno giocato un numero di partite diverso!";
            }
        }else{
            echo "Le due squadre hanno pareggiato!";
        }
    ?>
</body>
</html>