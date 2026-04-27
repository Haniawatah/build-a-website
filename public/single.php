<?php

include('../config/config.php');
include('../view/header.php');
$title = "status om php pdo och sqlite";

// Get details from the query string
$id = $_GET['id'] ?? null;

// Exit the script if the id is missing
if (!$id) {
    die("You have accessed this page without entering an is through the query string.");
}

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
    rowid = ?
;
EOD;

// Prepare the SQL statement so it can be executed
$stmt = $db->prepare($sql);

// Execute the SQL statement towards the database with arguments
$args = [$id];
$stmt->execute($args);

// Get the resultset
$res = $stmt->fetch();


// If empty resultset
if (!$res) {
    die("The query did not find a match in the database table, empty resultset.");
}

$id         = htmlentities($res['rowid'] ?? "");
$name       = htmlentities($res['namn'] ?? "");
$date       = htmlentities($res['datum'] ?? "");
$nameLength = htmlentities($res['namnlangd'] ?? "");

$checked = $nameLength === "Ja" ? 'Checked="Checked"' : null;


?><h1>Show specific row from database</h1>

<form>
    <fieldset>
        <legend>Row with id '<?= $id ?>'</legend>

        <p>
            <label>Id:
                <input type="text" name="id" value="<?= $id ?>" readonly="readonly">
            </label>
        </p>

        <p>
            <label>Name:
                <input type="text" name="name" value="<?= $name ?>" readonly="readonly">
            </label>
        </p>

        <p>
            <label>Date:
                <input type="text" name="date" value="<?= $date ?>" readonly="readonly">
            </label>
        </p>

        <p>
            <label>Namnlängd:
                <input type="checkbox" name="nameLength" value="Ja" <?= $checked ?> disabled="disabled">
            </label>
        </p>
    </fieldset>
</form>
?>
<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>
