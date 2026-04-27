<?php

include('../config/config.php');

$acronym = $_POST['acronym'] ?? '';
$password = $_POST['password'] ?? '';
$name = $_POST['name'] ?? '';

if (!$acronym || !$password) {
    setFlashMessage("warning", "All fields are required!");
    header("Location: create_user.php");
    exit();
}

$db = connectToDatabase("sqlite:../db/user.sqlite");

try {
    $sql = "INSERT INTO user (acronym, password, name, role) VALUES (?, ?, ?, 'user')";
    $stmt = $db->prepare($sql);
    $stmt->execute([$acronym, password_hash($password, PASSWORD_DEFAULT), $name]);
    setFlashMessage("success", "User created successfully! Please login.");
    header("Location: login.php");
} catch (PDOException $e) {
    setFlashMessage("warning", "Could not create user. The acronym might already exist.");
    header("Location: create_user.php");
}
exit();
