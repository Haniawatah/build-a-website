<?php

include("../config/config.php");

unset($_SESSION["user"]);
session_destroy();

setFlashMessage("success", "You have been logged out!");
header("Location: login.php");
exit();
