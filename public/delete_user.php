<?php

include('../config/config.php');

// Check admin access
$admin = $_SESSION["user"] ?? null;
if (!$admin) {
    setFlashMessage("warning", "Login required!");
    header("Location: login.php");
    exit();
}

$db = connectToDatabase("sqlite:../db/user.sqlite");

// Verify admin role
$stmt = $db->prepare("SELECT role FROM user WHERE acronym = ?");
$stmt->execute([$admin]);
if ($stmt->fetch()['role'] !== 'admin') {
    setFlashMessage("warning", "Admin access required!");
    header("Location: user.php");
    exit();
}

$userToDelete = $_GET['user'] ?? null;

// Prevent admin from deleting themselves
if ($userToDelete === $admin) {
    setFlashMessage("warning", "Cannot delete your own admin account!");
    header("Location: admin_users.php");
    exit();
}

if ($userToDelete) {
    $stmt = $db->prepare("DELETE FROM user WHERE acronym = ?");
    $stmt->execute([$userToDelete]);
    setFlashMessage("success", "User deleted successfully!");
}

header("Location: admin_users.php");
exit();
