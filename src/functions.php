<?php

/**
 * Exception handler to print out a HTML message with details on the exception,
 * useful to deal with uncaught exceptions.
 *
 * @return object as the database connection object.
 */
function connectToDatabase(string $dsn): object
{
    try {
        $db = new PDO($dsn);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Failed to connect to the database using DSN:<br>'$dsn'<br>";
        throw $e;
    }

    return $db;
}

/**
 * Set the flash message.
 *
 * @return void.
 */
function setFlashMessage(
    string $type,
    string $message
): void {
    $flashMessage = <<<EOD
    <div class="$type">
        <p>$message</p>
    </div>
    EOD;
    $_SESSION["flash-message"] = $flashMessage;
}

/**
 * Get the flash message and return it, if any.
 *
 * @return string with flash message, empty string of no message exists.
 */
function getFlashMessage(): string
{
    $flashMessage = $_SESSION["flash-message"] ?? "";
    unset($_SESSION["flash-message"]);

    return $flashMessage;
}
