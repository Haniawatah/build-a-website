<?php

include("../config/config.php");

$acronym = $_POST["acronym"] ?? "";
$password = $_POST["password"] ?? "";

// Set up database connection
$fileName = "../db/user.sqlite";
$dsn = "sqlite:$fileName";
$db = connectToDatabase($dsn);

try {
    // Get the password for a acronym
    $sql = "SELECT password FROM user WHERE acronym = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$acronym]);
    $res = $stmt->fetch();

    if ($res) {
        // Verify the password
        $success = password_verify($password, $res["password"]);
    } else {
        $success = false;
    }

    if (!$success) {
        setFlashMessage("warning", "Login failed, wrong user or password!");
        header("Location: login.php");
        exit();
    }

    // Login successful
    $_SESSION["user"] = $acronym;
    setFlashMessage("success", "Login successful, welcome $acronym!");
    header("Location: user.php");  // Changed from users.php to user.php
    exit();
} catch (PDOException $e) {
    setFlashMessage("warning", "Database error occurred!");
    header("Location: login.php");
    exit();
}
