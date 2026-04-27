<?php
include('../config/config.php');
include('../view/header.php');

$user = $_SESSION["user"] ?? null;
if (!$user) {
    setFlashMessage("warning", "You must be logged in to change password!");
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($newPassword !== $confirmPassword) {
        setFlashMessage("warning", "New passwords don't match!");
        header("Location: change_password.php");
        exit();
    }

    $db = connectToDatabase("sqlite:../db/user.sqlite");
    $stmt = $db->prepare("SELECT password FROM user WHERE acronym = ?");
    $stmt->execute([$user]);
    $userData = $stmt->fetch();

    if (!password_verify($currentPassword, $userData['password'])) {
        setFlashMessage("warning", "Current password is incorrect!");
        header("Location: change_password.php");
        exit();
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $sql = "UPDATE user SET password = ? WHERE acronym = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$hashedPassword, $user]);

    setFlashMessage("success", "Password changed successfully!");
    header("Location: user.php");
    exit();
}
?>

<h1>Change Password</h1>
<form method="post">
    <fieldset>
        <legend>Change your password</legend>
        <p>
            <label>Current Password:
                <input type="password" name="current_password" required>
            </label>
        </p>
        <p>
            <label>New Password:
                <input type="password" name="new_password" required>
            </label>
        </p>
        <p>
            <label>Confirm New Password:
                <input type="password" name="confirm_password" required>
            </label>
        </p>
        <p>
            <input type="submit" value="Change Password">
        </p>
    </fieldset>
</form>

<?php include('../view/footer.php'); ?>
