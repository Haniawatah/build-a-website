<?php
include('../config/config.php');
include('../view/header.php');
?>

<h1>Create New Account</h1>
<form method="post" action="create_user_process.php">
    <fieldset>
        <legend>Create new user account</legend>
        <p>
            <label>Acronym:
                <input type="text" name="acronym" required>
            </label>
        </p>
        <p>
            <label>Password:
                <input type="password" name="password" required>
            </label>
        </p>
        <p>
            <label>Name:
                <input type="text" name="name">
            </label>
        </p>
        <p>
            <input type="submit" value="Create Account">
        </p>
    </fieldset>
</form>

<?php include('../view/footer.php'); ?>
