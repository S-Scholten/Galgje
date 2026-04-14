<?php
session_start();

if (isset($_SESSION["word"])) {
    $word = strtolower($_SESSION["word"]);
} else {
    header("Location: galgjeKeuze.php");
    exit;
}
$guessedLetters = $_SESSION["guesses"] ?? [];
$incorrectGuesses = $_SESSION["incorrectGuesses"] ?? 0;

// if any guess in the first place
if (isset($_POST['guess'])) {
    $guess = strtolower($_POST['guess']);

    if (ctype_alpha($guess) && !in_array($guess, $guessedLetters)) {
        $guessedLetters[] = $guess;
        if (strpos($word, $guess) === false) {
            $incorrectGuesses++;
        }

        // Update session
        $_SESSION["guesses"] = $guessedLetters;
        $_SESSION["incorrectGuesses"] = $incorrectGuesses;
    }
}

// Displayed word
$displayedWord = "";
foreach (str_split($word) as $letter) {
    $displayedWord .= in_array($letter, $guessedLetters) ? $letter : "";
}

// Check game state win and lose
$gameOver = $incorrectGuesses >= 6;
$gameWon = !$gameOver && $displayedWord === $word;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galgje</title>
    <link rel="stylesheet" href="galgjeCSS.css">
</head>
<body>

<?php if ($gameWon || $gameOver) : ?>
    <div class="game-modal">
        <div class="content center">
            <?php if ($gameOver) : ?>
                <img src="images/lost.gif" alt="gif">
                <h4>Game over!</h4>
                <p>The correct answer was: <b><?php echo $word; ?></b></p>
            <?php elseif ($gameWon) : ?>
                <img src="images/victory.gif" alt="gif">
                <h4>Congratulations!</h4>
            <?php endif; ?>
            <button class="play-again" onclick="window.location.href='galgjeKeuze.php'">Play Again</button>
            <?php
            session_unset();
            session_destroy();
            ?>
        </div>
    </div>
<?php endif; ?>

<div class="container">
    <div class="hangman-box">
        <h1>Galgje</h1>
        <br>
        <img src="images/hangman-<?php echo $incorrectGuesses; ?>.svg" alt="hangmanImg">
    </div>
    
    <div class="game-box">
        <ul class="word-display">
            <?php foreach (str_split($word) as $letter) : ?>
                <li class="letter">
                    <?php echo in_array($letter, $guessedLetters) ? htmlspecialchars($letter) : ''; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <h4 class="guesses-text">
            Incorrect guesses: <b><?php echo $incorrectGuesses; ?> / 6</b>
        </h4>

        <div class="keyboard">
            <form method="POST">
                <?php foreach (range('a', 'z') as $letter) : 
                    $isGuessed = in_array($letter, $guessedLetters);
                    $isCorrect = $isGuessed && strpos($word, $letter) !== false;
                    $buttonClass = $isCorrect ? 'correct' : ($isGuessed ? 'incorrect' : '');
                    ?>
                    <button 
                        type="submit" 
                        name="guess" 
                        value="<?php echo $letter; ?>" 
                        class="<?php echo $buttonClass; ?>"
                        <?php echo $isGuessed ? 'disabled' : ''; ?>>
                        <?php echo strtoupper($letter); ?>
                    </button>
                <?php endforeach; ?>
            </form>
        </div>
    </div>
</div>

</body>
</html>
