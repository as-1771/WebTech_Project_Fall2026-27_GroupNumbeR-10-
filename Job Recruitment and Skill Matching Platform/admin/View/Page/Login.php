<?php require_once __DIR__ . "/../../Controller/LoginController.php"; ?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Admin.css">
    <script src="../Admin.js" defer></script>
    <title>Admin Login - AI Recruitment Platform</title>
</head>
<body>
    <div class="container login-container">
        <div class="header">
            <h1> Admin Login Portal </h1>
        </div>

        <?php if ($LoginError != "") { echo "<p class='error-center'>$LoginError</p>"; } ?>

        <form id="adminLoginForm" method="POST" action="Login.php" autocomplete="on">
            <fieldset>
                <legend> Login </legend>
                <table>
                    <tr>
                        <td><label for="Username">Username:</label></td>
                        <td>
                            <input type="text" name="Username" id="Username" placeholder="Enter username" autocomplete="username" value="<?php echo $Username; ?>">
                            <p class="error-text"><?php echo $UserError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Password">Password:</label></td>
                        <td>
                            <input type="password" name="Password" id="Password" placeholder="Enter password" autocomplete="current-password">
                            <div>
                                <input type="checkbox" id="toggleLoginPass" class="checkbox-no-margin">
                                <label for="toggleLoginPass">Show Password</label>
                            </div>
                            <p class="error-text"><?php echo $PassError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="remember-box">
                            <input type="checkbox" name="RememberMe" id="RememberMe" <?php if ($RememberChecked) echo "checked"; ?> class="checkbox-no-margin">
                            <label for="RememberMe">Remember Me</label>
                        </td>
                    </tr>
                </table>
            </fieldset>
            <br>
            <div class="btn-center">
                <input type="submit" id="submit" value="Login">
                <input type="reset" id="reset" value="Reset">
            </div>
            <p class="auth-link-text">No account? <a href="Register.php" class="auth-link">Register</a></p>
            <div class="back-btn-box">
                <a href="../../../index.html" class="back-btn">Back</a>
            </div>
        </form>
    </div>
</body>
</html>