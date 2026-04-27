<?php include '../view/header.php';?>
    <main class="today-page">
        <h1>Idag</h1>
        <p>Datum:<?php echo date('Y-m-d');?></p>
        <p>Veckodag:<span class="highlighted-day"><?php echo date('l');?></span></p>
        <p>Veckonummer:<?php echo date('W');?></p>
    </main>
    <?php include '../view/byline.php'; ?>
    <?php include '../view/footer.php';?>