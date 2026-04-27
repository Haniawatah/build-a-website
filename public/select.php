<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('../config/config.php');
include('../view/header.php');
$title = "status om php pdo och sqlite";

// Create a DSN for the database using its filename
$fileName = "../db/db.sqlite";
$dsn = "sqlite:$fileName";

// Connect to the database using the connectToDatabase function
$db = connectToDatabase($dsn);

// Create the SQL statement with placeholders
$sql = <<<EOD
SELECT
    rowid,
    *
FROM namnlista
WHERE
    namn = ?
    OR namn = ?
    OR namn = ?
;
EOD;

// Prepare the SQL statement so it can be executed
$stmt = $db->prepare($sql);

// Execute the SQL statement towards the database with arguments
$args = ['Mikael', 'Magnus', 'Carina'];
$stmt->execute($args);

// Get the resultset
$res = $stmt->fetchAll();
?>

<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 8px;
}
</style>

<table>
    <tr>
        <th>Id</th>
        <th>Namn</th>
        <th>Datum</th>
        <th>Namnlängd</th>
    </tr>

    <?php foreach ($res as $row) : ?>
    <tr>
        <td><?= htmlspecialchars($row['rowid']) ?></td>
        <td><?= htmlspecialchars($row['namn']) ?></td>
        <td><?= htmlspecialchars($row['datum']) ?></td>
        <td><?= htmlspecialchars($row['namnlangd']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>
