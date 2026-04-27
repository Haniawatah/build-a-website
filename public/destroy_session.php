<?php

// Start the session
session_start();


$_SESSION = [];


session_destroy();


header("Location: session.php");
exit;
