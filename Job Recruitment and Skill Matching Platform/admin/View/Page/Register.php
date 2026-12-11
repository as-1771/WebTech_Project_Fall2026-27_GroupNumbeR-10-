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
    <div class="container" style="max-width: 800px; margin: 30px auto;">
        <div class="header">
            <h1> Admin Registration Portal </h1>
        </div>

        <?php if ($DBError != "") { echo "<p style='color:red; text-align:center;'>$DBError</p>"; } ?>

        <form id="adminRegisterForm" method="POST" action="Register.php">
            <fieldset>
                <legend> Admin Information </legend>
                <table>
                    <tr>
                        <td><label for="FullName">Full Name:</label></td>
                        <td>
                            <input type="text" name="FullName" id="FullName" placeholder="Enter full name" value="<?php echo $FullName; ?>">
                            <p id="NameError" style="color:red;"><?php echo $NameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="AdminEmail">Email:</label></td>
                        <td>
                            <input type="email" name="AdminEmail" id="AdminEmail" placeholder="Enter email" value="<?php echo $Email; ?>">
                            <p id="EmailError" style="color:red;"><?php echo $EmailError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Phone">Phone:</label></td>
                        <td>
                            <input type="text" name="Phone" id="Phone" placeholder="e.g. 01712345678" value="<?php echo $Phone; ?>">
                            <p id="PhoneError" style="color:red;"><?php echo $PhoneError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Gender:</label></td>
                        <td>
                            <input type="radio" name="gender" id="Male" value="Male" <?php if($Gender=="Male") echo "checked"; ?>> Male
                            <input type="radio" name="gender" id="Female" value="Female" <?php if($Gender=="Female") echo "checked"; ?>> Female
                            <input type="radio" name="gender" id="Other" value="Other" <?php if($Gender=="Other") echo "checked"; ?>> Other
                            <p id="GenderError" style="color:red;"><?php echo $GenderError; ?></p>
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
                            <p id="UserError" style="color:red;"><?php echo $UserError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Password">Password:</label></td>
                        <td>
                            <input type="password" name="Password" id="Password" placeholder="Enter password">
                            <div style="font-size: 13px; color: #475569; margin-top: 4px;">
                                At least 8 characters with uppercase, lowercase, and a number
                            </div>
                            <div>
                                <input type="checkbox" id="togglePass" onclick="togglePasswordVisibility('Password')" style="margin-left: 0;"> 
                                <label for="togglePass">Show Password</label>
                            </div>
                            <p id="PassError" style="color:red;"><?php echo $PassError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="ConfirmPassword">Confirm Password:</label></td>
                        <td>
                            <input type="password" name="ConfirmPassword" id="ConfirmPassword" placeholder="Re-enter password">
                            <div>
                                <input type="checkbox" id="toggleConfirmPass" onclick="togglePasswordVisibility('ConfirmPassword')" style="margin-left: 0;"> 
                                <label for="toggleConfirmPass">Show Confirm Password</label>
                            </div>
                            <p id="ConfirmPassError" style="color:red;"><?php echo $ConfirmPassError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <br>
            <div style="text-align: center;">
                <input type="submit" id="submit" value="Register">
                <input type="reset" id="reset" value="Reset">
            </div>
            <p style="text-align:center; color:#1e293b;">Already have an account? <a href="Login.php" style="color:#2563eb; font-weight:bold;">Login</a></p>
        </form>
    </div>
</body>
</html>