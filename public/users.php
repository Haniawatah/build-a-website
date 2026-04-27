<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('../config/config.php');
include('../view/header.php');
$title = "status om php pdo och sqlite";
?><h1><?= $title ?></h1><?php

// Create a DSN for the database using its filename
$fileName = "../db/user.sqlite";
$dsn = "sqlite:$fileName";

// Check if database file exists, if not create it
if (!file_exists($fileName)) {
    // Create the database file
    $db = new PDO($dsn);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read and execute the SQL from init.sql
    $sql = file_get_contents("../db/init.sql");
    $db->exec($sql);
} else {
    $db = connectToDatabase($dsn);
}

try {
    // Create the SQL statement with placeholders
    $sql = <<<EOD
    SELECT
        acronym,
        name,
        role,
        avatar,
        signature
    FROM user
    ;
    EOD;

    // Prepare and execute the SQL statement
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $res = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}
?>

<style>
table {
    border: 1px solid #666;
    border-collapse: collapse;
    width: 100%;
}

th {
    border: 1px solid #666;
    border-bottom: 1px solid #666;
    background-color: #f2f2f2;
    padding: 8px;
    text-align: left;
}

td {
    border: 1px solid #666;
    padding: 8px;
    text-align: left;
}

tr:nth-child(odd) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #e6e6e6;
}
</style>

<table>
    <tr>
        <th>Acronym</th>
        <th>Name</th>
        <th>Role</th>
        <th>Avatar</th>
        <th>Signature</th>
    </tr>

    <?php foreach ($res as $row) : ?>
    <tr>
        <td>
            <a href="profile.php?user=<?=($row['acronym']) ?>"><?=($row['acronym']) ?></a></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['role']) ?></td>
        <td><?= htmlspecialchars($row['avatar']) ?></td>
        <td><?= htmlspecialchars($row['signature']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>
