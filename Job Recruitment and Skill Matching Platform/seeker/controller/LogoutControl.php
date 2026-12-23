<?php
session_start();

// remove everything saved in the session
session_unset();
session_destroy();

// go back to the login page
header("Location: ../view/WebPages/Login.php");
exit();
?>