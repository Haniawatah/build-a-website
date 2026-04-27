<?php

$res = isset($_GET["date"]) ? $_GET["date"] : "No date parameter provided.";
?>
<p><?= htmlspecialchars($res) ?></p>