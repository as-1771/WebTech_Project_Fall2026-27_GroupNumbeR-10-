<?php require_once __DIR__ . "/../../Controller/RegisterController.php"; ?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Admin.css">
    <script src="../Admin.js" defer></script>
    <title>Admin Registration - AI Recruitment Platform</title>
</head>
<body>
    <div class="container register-container">
        <div class="header">
            <h1> Admin Registration Portal </h1>
        </div>

        <?php if ($DBError != "") { echo "<p class='error-center'>$DBError</p>"; } ?>

        <form id="adminRegisterForm" method="POST" action="Register.php">
            <fieldset>
                <legend> Admin Information </legend>
                <table>
                    <tr>
                        <td><label for="FullName">Full Name:</label></td>
                        <td>
                            <input type="text" name="FullName" id="FullName" placeholder="Enter full name" value="<?php echo $FullName; ?>">
                            <p id="NameError" class="error-text"><?php echo $NameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="AdminEmail">Email:</label></td>
                        <td>
                            <input type="email" name="AdminEmail" id="AdminEmail" placeholder="Enter email" value="<?php echo $Email; ?>">
                            <p id="EmailError" class="error-text"><?php echo $EmailError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Phone">Phone:</label></td>
                        <td>
                            <input type="text" name="Phone" id="Phone" placeholder="e.g. 01712345678" value="<?php echo $Phone; ?>">
                            <p id="PhoneError" class="error-text"><?php echo $PhoneError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Gender:</label></td>
                        <td>
                            <input type="radio" name="gender" id="Male" value="Male" <?php if($Gender=="Male") echo "checked"; ?>> Male
                            <input type="radio" name="gender" id="Female" value="Female" <?php if($Gender=="Female") echo "checked"; ?>> Female
                            <input type="radio" name="gender" id="Other" value="Other" <?php if($Gender=="Other") echo "checked"; ?>> Other
                            <p id="GenderError" class="error-text"><?php echo $GenderError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend> Account </legend>
                <table>
                    <tr>
                        <td><label for="Username">Username:</label></td>
                        <td>
                            <input type="text" name="Username" id="Username" placeholder="4 - 15 characters" value="<?php echo $Username; ?>">
                            <p id="UserError" class="error-text"><?php echo $UserError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Password">Password:</label></td>
                        <td>
                            <input type="password" name="Password" id="Password" placeholder="Enter password">
                            <div class="pass-hint">
                                At least 8 characters with uppercase, lowercase, and a number
                            </div>
                            <div>
                                <input type="checkbox" id="togglePass" onclick="togglePasswordVisibility('Password')" class="checkbox-no-margin"> 
                                <label for="togglePass">Show Password</label>
                            </div>
                            <p id="PassError" class="error-text"><?php echo $PassError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="ConfirmPassword">Confirm Password:</label></td>
                        <td>
                            <input type="password" name="ConfirmPassword" id="ConfirmPassword" placeholder="Re-enter password">
                            <div>
                                <input type="checkbox" id="toggleConfirmPass" onclick="togglePasswordVisibility('ConfirmPassword')" class="checkbox-no-margin"> 
                                <label for="toggleConfirmPass">Show Confirm Password</label>
                            </div>
                            <p id="ConfirmPassError" class="error-text"><?php echo $ConfirmPassError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <br>
            <div class="btn-center">
                <input type="submit" id="submit" value="Register">
                <input type="reset" id="reset" value="Reset">
            </div>
            <p class="auth-link-text">Already have an account? <a href="Login.php" class="auth-link">Login</a></p>
            <div class="back-btn-box">
                <a href="../../../index.html" class="back-btn">Back</a>
            </div>
        </form>
    </div>
</body>
</html>