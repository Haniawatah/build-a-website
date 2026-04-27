<?php
include('../config/config.php');
include('../view/header.php');

// Kontrollera om 'query' finns i URL:en och använd det för sökningen
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

?>

<form action="search.php" method="get">
    <label for="query">Sök efter namn:</label>
    <input type="text" id="query" name="query" value="<?= htmlspecialchars($query) ?>">
    <button type="submit">Sök</button>
</form>

<?php
if (!empty($query)) {
    // Skapa anslutning till databasen
    $fileName = "../db/db.sqlite";
    $dsn = "sqlite:$fileName";
    $db = connectToDatabase($dsn);

    // Sök efter namn som matchar delvis i tabell 1 och tabell 2
    function searchNamesInTable($db, $table, $query)
    {
        $sql = "SELECT * FROM $table WHERE namn LIKE ?";
        $stmt = $db->prepare($sql);
        $stmt->execute(["%$query%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Sök i första tabellen
    $results1 = searchNamesInTable($db, 'namnlista1', $query);

    // Sök i andra tabellen
    $results2 = searchNamesInTable($db, 'namnlista2', $query);

    // Visa resultaten
    if (!empty($results1) || !empty($results2)) {
        echo "<h2>Sökresultat för \"$query\"</h2>";

        foreach ($results1 as $row) {
            echo "<p><a href='name.php?query=" . urlencode($row['namn']) . "'>{$row['namn']}</a></p>";
        }

        foreach ($results2 as $row) {
            echo "<p><a href='name.php?query=" . urlencode($row['namn']) . "'>{$row['namn']}</a></p>";
        }
    } else {
        echo "<p>Ingen information om namnet kunde hittas.</p>";
    }
}

include('../view/footer.php');
?>
