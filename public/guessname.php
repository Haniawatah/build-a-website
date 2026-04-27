<?php

include('../config/config.php');
include('../view/header.php');
// Starta sessionen
require_once '../src/calendar.php'; // Inkludera funktionen för att få namnen och betydelserna

// Hämta arrayen med namn och deras betydelser från calendar.php
$names = getNamesAndMeanings();

// Slumpa fram ett namn
$randomName = array_rand($names);
$meaning = $names[$randomName];

// Spara det slumpade namnet i sessionen
$_SESSION['name_to_guess'] = $randomName;
require_once '../src/calendar.php';
?>
    <h2>Gissa Namn</h2>
    <p>Betydelse av namnet: <strong><?php echo $meaning; ?></strong></p>

    <form action="process_guess.php" method="POST">
        <label for="guess">Vilket namn hör till denna betydelse?</label>
        <input type="text" id="guess" name="guess" required>
        <button type="submit">Skicka</button>
    </form>
<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>