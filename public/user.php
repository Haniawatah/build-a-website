<?php
include('../config/config.php');
include('../view/header.php');
$title = "show profile for logged in user";
$user = $_SESSION["user"] ?? null;
if (!$user) {
    setFlashMessage("warning", "Only a logged in user can access the page user.php!");
    header("Location: login.php");
    exit();
}

// Create a DSN for the database using its filename
$fileName = "../db/user.sqlite";
$dsn = "sqlite:$fileName";

// Connect to the database
$db = connectToDatabase($dsn);

$sql = <<<EOD
SELECT
    acronym,
    name,
    role,
    avatar,
    signature
FROM user
WHERE
    acronym = ?
;
EOD;

$stmt = $db->prepare($sql);
$args = [$user];
$stmt->execute($args);
$res = $stmt->fetch();

// User profile display
?>

<h1>User Profile</h1>
<div class="profile">
    <p><strong>Username:</strong> <?= htmlspecialchars($user) ?></p>
    <?php if ($res) : ?>
        <p><strong>Name:</strong> <?= htmlspecialchars($res['name'] ?? '') ?></p>
        <p><strong>Role:</strong> <?= htmlspecialchars($res['role'] ?? '') ?></p>
        <p><strong>Avatar:</strong> <?= htmlspecialchars($res['avatar'] ?? '') ?></p>
        <p><strong>Signature:</strong> <?= htmlspecialchars($res['signature'] ?? '') ?></p>
    <?php endif; ?>
    
    <div class="actions">
        <p><a href="update_profile.php">Update Profile</a></p>
        <p><a href="change_password.php">Change Password</a></p>
        <p><a href="delete_account.php" class="danger" onclick="return confirm('Are you sure you want to delete your account?')">Delete Account</a></p>
    </div>
</div>

<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>
