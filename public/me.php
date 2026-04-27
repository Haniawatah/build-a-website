<?php
include('../config/config.php');
$title = 'Om mig';
// Set the timezone
date_default_timezone_set('Europe/Stockholm');
// The date of today
$today = date('Y-m-d H:i:s');
// Name of the week day
$weekday = date('l');
include('../view/header.php');
?>
<main class="main">
    <article class="article">

        <div class="content-center">
            <h1>Lite Om Mig</h1>
            <p>Välkomna till min sida som handlar om mig.</p>
            <img src="img/me.png" width="300" class="me" alt="Bild på mig">
            <p>Mitt namn är Hani och jag studerar webbprogrammering, där jag lär mig både backend- och frontend-utveckling. 
            Utbildningen ger mig en bred kunskap om hela utvecklingsprocessen, från serverlogik till användarupplevelse och design. 
            Mitt mål är att bli en professionell fullstack-utvecklare och skapa kompletta, 
            funktionella och användarvänliga webblösningar.</p>
            <p>Dagens datum är <?= $today ?> och idag är det <?= $weekday ?>.</p>
        </div>

        <footer class="byline">
        </footer>
    </article>
</main>
    <?php include '../view/byline.php'; ?>
    <?php include('../view/footer.php') ?>