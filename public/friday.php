<?php
include('../config/config.php');
$title = 'I\'m Crazy';
include('../view/header.php');
?>
<main class="content-center">
    <article class="article2">
        <h1>Välkomna till min galna sida</h1>
        <p>You will never forget what you will see.</p>

        <?php include('../view/php/if.php'); ?>
        <?php include('../view/php/get.php'); ?>
    </article>
</main>

<?php include('../view/byline.php'); ?>
<?php include('../view/footer.php'); ?>
