<?php

include('../config/config.php');
include('../view/header.php');
// Starta sessionen
?>
    <h1>Session Details</h1>
    <pre>
        <?php
        if (!empty($_SESSION)) {
            print_r($_SESSION);
        } else {
            echo "Sessionen är tom.";
        }
        ?>
    </pre>
    <form action="destroy_session.php" method="POST">
    <button type="submit">Förstör Sessionen</button>
    </form>
    <a href="guessname.php">Tillbaka till startsidan</a>

<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>
