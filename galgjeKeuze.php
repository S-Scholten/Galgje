<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galgje Keuze</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="test">
    <div class="centerText">
    <h1>Galgje</h1>
    <p>Wil je zelf een word kiezen of een random woord?</p>
    </div>

    <?php

    $randomWords = [
        "river",
        "performance",
        "peak",
        "discipline",
        "threaten",
        "conversation",
        "poem",
        "reduction",
        "honor",
        "standard",
        "nut",
        "scholar",
        "sermon",
        "rebellion",
        "write",
        "pump",
        "qualified",
        "launch",
        "pick",
        "charge",
        "stick",
        "factor",
        "whisper",
        "lifestyle",
        "cold",
        "variation",
        "decade",
        "dismiss",
        "turkey",
        "dome",
        "temple",
        "collapse",
        "stake",
        "cell",
        "charity",
        "breathe",
        "tooth",
        "copyright",
        "cream",
        "sight",
        "Venus",
        "payment",
        "inspiration",
        "college",
        "convention",
        "nightmare",
        "commission",
        "vain",
        "wrap",
        "demonstrator"
    ];

    if (isset($_GET)) {
        if (isset($_GET["self"]) && !empty($_GET["self"]) &&  ctype_alpha($_GET["self"])) {
            $_SESSION["word"] = $_GET["self"];
            header('Location: galgje.php');
        } elseif (isset($_GET["random"])) {
            $_SESSION["word"] = $randomWords[random_int(0, (count($randomWords) - 1))];
            header('Location: galgje.php');
        }
    }

    ?>
    <div class="centerText">
        <form action="" method="get" >
            <div>
                <label for="self"></label>
                <input type="text" name="self" id="self" placeholder="Zelf een woord kiezen">
                <input type="submit" value="Spelen">
            </div>
        </form>
        <form method="get">
            <div>
                <input type="submit" value="Random" name="random" id="random">
            </div>
        </form>
    </div>
</body>

</html>
