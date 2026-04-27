<?php

// Starta sessionen
session_start();

$guess = $_POST['guess'] ?? null;

$correctName = $_SESSION['name_to_guess'] ?? null;


if ($guess && strtolower($guess) === strtolower($correctName)) {
    // Rätt gissning, spara flashmeddelande
    $_SESSION['flash_message'] = "Grattis! Du gissade rätt. Namnet var $correctName.";
} else {
    // Fel gissning, spara flashmeddelande
    $_SESSION['flash_message'] = "Tyvärr, fel gissning. Rätt namn var $correctName.";
}

header("Location: result.php");
exit;
