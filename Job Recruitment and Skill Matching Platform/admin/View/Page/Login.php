<?php require_once __DIR__ . "/../../Controller/LoginController.php"; ?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Admin.css">
    <script src="../JS/Admin.js" defer></script>
    <title>Admin Login - AI Recruitment Platform</title>
</head>
<body>
    <div class="container" style="max-width: 600px; margin: 30px auto;">
        <div class="header">
            <h1> Admin Login Portal </h1>
        </div>

        <?php if ($LoginError != "") { echo "<p style='color:red; text-align:center;'>$LoginError</p>"; } ?>

        <form id="adminLoginForm" method="POST" action="Login.php">
            <fieldset>
                <legend> Login </legend>
                <table>
                    <tr>
                        <td><label for="Username">Username:</label></td>
                        <td>
                            <input type="text" name="Username" id="Username" placeholder="Enter username" value="<?php echo $Username; ?>">
                            <p style="color:red;"><?php echo $UserError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Password">Password:</label></td>
                        <td>
                            <input type="password" name="Password" id="Password" placeholder="Enter password">
                            <div>
                                <input type="checkbox" onclick="togglePasswordVisibility('Password')" style="margin-left: 0;">
                                <label>Show Password</label>
                            </div>
                            <p style="color:red;"><?php echo $PassError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: left;">
                            <input type="checkbox" name="RememberMe" id="RememberMe" <?php if ($RememberChecked) echo "checked"; ?> style="margin-left: 0;">
                            <label for="RememberMe">Remember Me</label>
                        </td>
                    </tr>
                </table>
            </fieldset>
            <br>
            <div style="text-align: center;">
                <input type="submit" id="submit" value="Login">
                <input type="reset" id="reset" value="Reset">
            </div>
            <p style="text-align:center; color:#1e293b;">No account? <a href="Register.php" style="color:#2563eb; font-weight:bold;">Register</a></p>
        </form>
    </div>
</body>
</html>