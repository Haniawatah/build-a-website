<?php
include('../config/config.php');
include('../view/header.php');

// Admin check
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

$userToEdit = $_GET['user'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $avatar = $_POST['avatar'];
    $signature = $_POST['signature'];

    $stmt = $db->prepare("UPDATE user SET name = ?, role = ?, avatar = ?, signature = ? WHERE acronym = ?");
    $stmt->execute([$name, $role, $avatar, $signature, $userToEdit]);
    setFlashMessage("success", "User updated successfully!");
    header("Location: admin_users.php");
    exit();
}

// Get user data
$stmt = $db->prepare("SELECT * FROM user WHERE acronym = ?");
$stmt->execute([$userToEdit]);
$user = $stmt->fetch();
?>

<h1>Edit User: <?= htmlspecialchars($userToEdit) ?></h1>
<form method="post">
    <fieldset>
        <p><label>Name: <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>"></label></p>
        <p><label>Role: 
            <select name="role">
                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </label></p>
        <p><label>Avatar: <input type="text" name="avatar" value="<?= htmlspecialchars($user['avatar']) ?>"></label></p>
        <p><label>Signature: <textarea name="signature"><?= htmlspecialchars($user['signature']) ?></textarea></label></p>
        <p>
            <input type="submit" value="Save Changes">
            <a href="admin_users.php">Cancel</a>
        </p>
    </fieldset>
</form>

<?php include('../view/footer.php'); ?>
