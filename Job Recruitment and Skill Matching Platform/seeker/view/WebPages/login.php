<?php include "../../controller/LoginControl.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../UI/Job-Seeker.css?v=2">
</head>
<body>

    <div class="topbar">
        <h3>✔ skillmatch</h3>
    </div>

    <div class="form-box">

        <span class="role" id="roleName">Job Seeker</span>
        <h2>Login</h2>

        <form onsubmit="return checkLogin()" action="" method="post">
            <fieldset>
                <legend> Login Information </legend>
                <table>
                    <tr>
                        <td> <label for="Username"> Username : </label> </td>
                        <td>
                            <input type="text" id="Username" name="username" placeholder="Enter Your Username" value="<?php echo htmlspecialchars($username); ?>">
                            <p id="UsernameError"><?php echo $UsernameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="Password"> Password : </label> </td>
                        <td>
                            <input type="password" id="Password" name="password" placeholder="Enter Your Password" value="<?php echo htmlspecialchars($password); ?>" >
                            <p id="PasswordError"><?php echo $PasswordError; ?> </p>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="checks">
                            <input type="checkbox" name="remember" id="remember" <?php if($remember) echo "checked" ?>>
                            <label for="remember">Remember Me</label>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <button type="submit" class="btn blue full">Login</button>
        </form>

                <p class="link-text">
            New here? <a href="Register.php" id="registerLink">Create an account</a>
        </p>

        <p class="link-text">
            <a href="../../../index.html">&larr; Back</a>
        </p>

    </div>

    <script src="../Job-Seeker.js?v=3"></script>

</body>
</html>