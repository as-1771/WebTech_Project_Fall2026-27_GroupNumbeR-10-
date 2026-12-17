<?php
session_start();

// Session er sob data clear kora
session_unset();
session_destroy();

// Logout er por Login page e pathiye deya
header("Location: Login.php");
exit();
?>
