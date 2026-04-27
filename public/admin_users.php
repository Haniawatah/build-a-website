<?php
include('../config/config.php');
include('../view/header.php');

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

// Get all users
$stmt = $db->prepare("SELECT acronym, name, role, avatar, signature FROM user");
$stmt->execute();
$users = $stmt->fetchAll();
?>

<h1>User Administration</h1>
<a href="create_user.php" class="button">Create New User</a>

<table>
    <tr>
        <th>Username</th>
        <th>Name</th>
        <th>Role</th>
        <th>Avatar</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($users as $user) : ?>
    <tr>
        <td><?= htmlspecialchars($user['acronym']) ?></td>
        <td><?= htmlspecialchars($user['name']) ?></td>
        <td><?= htmlspecialchars($user['role']) ?></td>
        <td><?= htmlspecialchars($user['avatar']) ?></td>
        <td>
            <a href="profile.php?user=<?= htmlspecialchars($user['acronym']) ?>">View</a> |
            <a href="update_user.php?user=<?= htmlspecialchars($user['acronym']) ?>">Edit</a> |
            <a href="delete_user.php?user=<?= htmlspecialchars($user['acronym']) ?>" 
               onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include('../view/footer.php'); ?>
