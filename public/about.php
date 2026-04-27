<?php
include('../config/config.php');
$title = 'Om kurs och webbplatsen';
include('../view/header.php');
?>
<main class="two-column-layout">
    <div class="content-center">
        <h1>Om kursen och webbplatsen</h1>
        <p>Jag studerar webbprogrammering på BTH, vilket är en treårig utbildning på 180 högskolepoäng. 
        Under utbildningen lär jag mig både frontend och backend, vilket ger mig en bred förståelse för hela webbutvecklingsprocessen. 
        Jag får arbeta med moderna teknologier och verktyg som HTML, CSS, 
        JavaScript och PHP, samtidigt som jag lär mig att hantera databaser och servermiljöer. 
        Utbildningen hjälper mig att utveckla både teoretiska kunskaper och praktiska färdigheter genom olika projekt och laborationer. 
        Mitt mål är att bli en professionell fullstack-utvecklare och kunna bygga kompletta och funktionella webbapplikationer.</p>
        <img src="img/webb.jpg" alt="Web Development" style="margin-bottom: 20px; max-width: 100%; height: auto;">
        <a href="https://example.com" class="github-link">Github_kursrepo</a>
    </div>

    <aside class="aside-right">
        <h3>Innehållsförteckning</h3>
        <ul>
            <li><a href="me.php">Me</a></li>
            <li><a href="report.php">Report</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="today.php">Today</a></li> 
        </ul>
    </aside>
</main>

    <?php include '../view/byline.php'; ?>
    <?php include('../view/footer.php'); ?>