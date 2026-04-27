<!doctype html>
<html lang="sv">
<head>
    <meta charset="utf-8">
    <title>min liten webbsida</title>
    <meta name="referrer" content="unsafe-url">
    <link rel="shortcut icon" href="img/favicon.png">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header" style="background-image: url('img/coding.jpg'); background-size: cover; background-position: center;">
<img class="logo" src="img/favicon.png" alt="Site Logo">
    <span class="title">webtec</span>
    <span class="subtitle">Min rapportsida</span>
</header>
<header>
    <nav>
        <ul>
            <li><a href="me.php">Me</a></li>
            <li><a href="report.php">Report</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="today.php">Today</a></li> 
            <li><a href="friday.php">Friday</a></li> 
            <li><a href="photocal.php">photocal</a></li> 
            <li><a href="session.php">session</a></li>
            <li><a href="guessname.php">guessname</a></li>
            <li><a href="name.php">name</a></li>
            <li><a href="search.php">search</a></li>
            <?php $user = $_SESSION["user"] ?? null; ?>
            <?php if ($user) : ?> 
                <li><a href="user.php"><?= htmlspecialchars($user) ?></a></li>
                <?php
                // Initialize database connection
                $db = connectToDatabase("sqlite:../db/user.sqlite");
                $stmt = $db->prepare("SELECT role FROM user WHERE acronym = ?");
                $stmt->execute([$user]);
                $userRole = $stmt->fetch();
                if ($userRole && $userRole['role'] === 'admin') : ?> 
                    <li><a href="admin_users.php">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="logout.php">logout</a></li>
            <?php else : ?>
                <li><a href="login.php">login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <p class="center-text">Lite om mig</p>
</header>

<?= getFlashMessage() ?>