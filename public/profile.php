<?php

include('../config/config.php');
include('../view/header.php');
$title = "show profile for one user";

// Get details from the query string
$user = $_GET['user'] ?? null;

// Fix the error message typo
if (!$user) {
    die("You have accessed this page without entering a user through the query string.");  // Fixed typo in message
}

// Create a DSN for the database using its filename
$fileName = "../db/user.sqlite";
$dsn = "sqlite:$fileName";

// Connect to the database using the connectToDatabase function
$db = connectToDatabase($dsn);

// Create the SQL statement with placeholders
$sql = <<<EOD
SELECT
    acronym,
    name,
    role,
    avatar,
    signature
FROM user
WHERE
    acronym = ?
;
EOD;

// Prepare the SQL statement so it can be executed
$stmt = $db->prepare($sql);

// Execute the SQL statement towards the database with arguments
$args = [$user];
$stmt->execute($args);

// Get the resultset
$res = $stmt->fetch();


// If empty resultset
if (!$res) {
    die("The query did not find a match in the database table, empty resultset.");
}

// Fix the variable assignment to use 'name' instead of 'namn'
$acronym    = htmlentities($res['acronym'] ?? "");
$name       = htmlentities($res['name'] ?? "");     // Changed from 'namn' to 'name'
$role       = htmlentities($res['role'] ?? "");
$avatar     = htmlentities($res['avatar'] ?? "");
$signature  = htmlentities($res['signature'] ?? "");

?><h1>Show specific row from database</h1>

<form>
    <fieldset>
        <legend>Row with user '<?= $acronym ?>'</legend>

        <p>
            <label>Acronym
                <input type="text" name="id" value="<?= $acronym ?>" readonly="readonly">
            </label>
        </p>

        <p>
            <label>Name
                <input type="text" name="name" value="<?= $name ?>" readonly="readonly">
            </label>
        </p>

        <p>
            <label>Role
                <input type="text" name="role" value="<?= $role ?>" readonly="readonly">
            </label>
        </p>

        <p>
            <label>Avatar
                <input type="text" name="avatar" value="<?= $avatar ?>" readonly="readonly">
            </label>
        </p>

        <p>
            <label>Signature
                <input type="text" name="signature" value="<?= $signature ?>" readonly="readonly">
            </label>
        </p>
    </fieldset>
</form>

<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>
