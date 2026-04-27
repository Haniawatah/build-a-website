<?php
include('../config/config.php');
include('../view/header.php');

$user = $_SESSION["user"] ?? null;
if (!$user) {
    setFlashMessage("warning", "You must be logged in to update your profile!");
    header("Location: login.php");
    exit();
}

// Create a DSN for the database using its filename
$fileName = "../db/user.sqlite";
$dsn = "sqlite:$fileName";

// Connect to the database
$db = connectToDatabase($dsn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $avatar = $_POST['avatar'];
    $signature = $_POST['signature'];

    // Validate inputs
    if (!empty($name) && !empty($avatar) && !empty($signature)) {
        // Update profile in the database
        $stmt = $db->prepare("UPDATE user SET name = ?, avatar = ?, signature = ? WHERE acronym = ?");
        $stmt->execute([$name, $avatar, $signature, $user]);

        setFlashMessage("success", "Profile updated successfully.");
        header("Location: user.php");
        exit();
    } else {
        setFlashMessage("warning", "All fields are required.");
    }
}

// Fetch current user data
$stmt = $db->prepare("SELECT name, avatar, signature FROM user WHERE acronym = ?");
$stmt->execute([$user]);
$userData = $stmt->fetch();

// Set default values if data is missing
$userData = [
    'name' => $userData['name'] ?? '',
    'avatar' => $userData['avatar'] ?? '',
    'signature' => $userData['signature'] ?? ''
];

?>

<h1>Update Profile</h1>
<form method="POST" action="update_profile.php">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($userData['name']) ?>" required>
    
    <label for="avatar">Avatar URL:</label>
    <input type="text" id="avatar" name="avatar" value="<?= htmlspecialchars($userData['avatar']) ?>" required>
    
    <label for="signature">Signature:</label>
    <textarea id="signature" name="signature" required><?= htmlspecialchars($userData['signature']) ?></textarea>
    
    <button type="submit">Update Profile</button>
</form>

<?php include '../view/byline.php'; ?>
<?php include('../view/footer.php'); ?>
