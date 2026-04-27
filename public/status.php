<?php

include('../config/config.php');
include('../view/header.php');
$title = "status om php pdo och sqlite";



if (class_exists('PDO')) {
    echo "<p>PDO exists and the following PDO drivers are loaded.<pre>";
    print_r(PDO::getAvailableDrivers());
    echo "</pre></p>";
}

if (in_array("sqlite", PDO::getAvailableDrivers())) {
    echo "<p style='color:green'>sqlite PDO driver IS enabled</p>";
} else {
    echo "<p style='color:red'>sqlite PDO driver IS NOT enabled</p>";
}

?>
<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php');
