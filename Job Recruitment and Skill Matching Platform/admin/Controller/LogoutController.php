<?php
session_start();
session_unset();
session_destroy();
header("Location: ../View/Page/Login.php");
exit();
?>