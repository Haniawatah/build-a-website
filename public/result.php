<?php

include('../config/config.php');
include('../view/header.php');

// Hämta flashmeddelandet från sessionen
$flashMessage = $_SESSION['flash_message'] ?? null;

// Töm flashmeddelandet efter att det har visats
unset($_SESSION['flash_message']);
?>
<h2>Resultat</h2>
<?php if ($flashMessage) : ?>
    <p><?php echo $flashMessage; ?></p>
<?php else : ?>
    <p>Inget resultat tillgängligt.</p>
<?php endif; ?>

<a href="guessname.php">Spela igen</a>

<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>
