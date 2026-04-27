<?php

// Check if 'date' parameter is set and sanitize it
if (isset($_GET['date'])) {
    $inputDate = $_GET['date'];
    $timestamp = strtotime($inputDate);
} else {
    $timestamp = time();
}

// Extract parts of the date
$currentYear = date('Y', $timestamp);
$weekday = date("l", $timestamp);
$dayOfMonth = date("d", $timestamp);
$monthNum = date("m", $timestamp);
$dayNum = date('N', $timestamp);
$dayStr = date('l', $timestamp);

// Prepare message based on the day of the week
$message = "";
if ($dayNum == 5) {
    $message = "Idag är det fredag! YeeHaa :) "; // If it’s Friday
} elseif ($dayNum < 5) {  // Fixed the spacing issue here
    $daysUntilFriday = 5 - intval($dayNum);
    $message = "Det är fredag om " . $daysUntilFriday . " dagar";
} else {
    $message = "Idag är det inte fredag :/ ";
}
?>

<?php if ($dayNum == 5) :?>
<style>
    /* Your CSS styles for the page */
    .body {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 100vh;
        margin: 0;
    }

    .article2 {
        background-color: #ff69b4;
        padding: 30px;
        margin: 10px auto;
        width: 75vw;
        height: auto;
        max-height: 150vh;
        border-radius: 50px;
        box-shadow: 0 15px 30px rgba(0, 255, 127, 0.9);
        font-family: 'Courier New', monospace;
        color: #fff;
        text-align: center;
        border: 5px dashed #ff0000;
        animation: crazy-colors 5s infinite, crazy-transform 3s infinite;
        position: relative;
        overflow: hidden;
    }

    @keyframes crazy-colors {
        0% { background-color: #ff69b4; color: #0000ff; border-color: #ff0000; }
        25% { background-color: #00ff7f; color: #ff4500; border-color: #0000ff; }
        50% { background-color: #1e90ff; color: #ffff00; border-color: #00ff7f; }
        75% { background-color: #ffa500; color: #9400d3; border-color: #ff69b4; }
        100% { background-color: #ff69b4; color: #0000ff; border-color: #ff0000; }
    }

    @keyframes crazy-transform {
        0%, 100% { transform: rotate(5deg) translateY(0) scale(1); }
        25% { transform: rotate(-10deg) translateY(-5px) scale(1.1); }
        50% { transform: rotate(10deg) translateY(5px) scale(1.05); }
        75% { transform: rotate(-5deg) translateY(-5px) scale(1.2); }
    }

    .smiley {
        font-size: 5rem;
        animation: bounce 1s infinite;
        display: block;
        margin: 0 auto;
        color: #ff4500;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }
</style>
<?php endif; ?>



    <h2>Friday Awaits</h2>
    <p><?= htmlspecialchars($message)?></p> <!-- Safely output the message -->

    <ul>
        <li>Veckodagen är nu <?= htmlspecialchars($weekday)?>.</li>
        <li>Dagen i månaden är <?= htmlspecialchars($dayOfMonth)?>.</li>
        <li>Månaden nummer är <?= htmlspecialchars($monthNum)?>.</li>
        <li>Dagens nummer <?= htmlspecialchars($dayNum)?>.</li>
        <li>Dagen sträng <?= htmlspecialchars($dayStr)?>.</li>
    </ul>

    <?php if ($dayNum == 5) :?>
    <article class="article2">
        <h1>Fredag Fest!</h1>
        <p>Let the Friday celebrations begin with style!</p>
        <div class="smiley">😊</div>
    </article>
    <?php endif;?>
