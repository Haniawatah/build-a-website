<?php

include('../config/config.php');
include('../view/header.php');


// Kontrollera om 'query' finns i URL:en
if (!isset($_GET['query']) || empty(trim($_GET['query']))) {
    echo "<p>Du måste fylla i querysträngen.</p>";
    include '../view/footer.php';
    exit();
}

$query = trim($_GET['query']);

// Skapa anslutning till databasen
$fileName = "../db/db.sqlite";
$dsn = "sqlite:$fileName";
$db = connectToDatabase($dsn);

// Funktion för att söka efter namn i en tabell
function searchNameInTable($db, $table, $query)
{
    $sql = "SELECT * FROM $table WHERE namn = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$query]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Sök i första tabellen
$res1 = searchNameInTable($db, 'namnlista1', $query);

// Sök i andra tabellen om ingen information hittades i första tabellen
$res2 = searchNameInTable($db, 'namnlista2', $query);

// Visa resultat
if (!empty($res1) || !empty($res2)) {
    echo "<h2>Detaljer för namnet \"$query\"</h2>";
    foreach ($res1 as $row) {
        echo "<p>Id: {$row['rowid']}, Namn: {$row['namn']}, Datum: {$row['datum']}, Namnlängd: {$row['namnlangd']}</p>";
    }
    foreach ($res2 as $row) {
        echo "<p>Id: {$row['rowid']}, Namn: {$row['namn']}, Datum: {$row['datum']}, Namnlängd: {$row['namnlangd']}</p>";
    }
} else {
    echo "<p>Ingen information om namnet kunde hittas.</p>";
}

include('../view/footer.php');
