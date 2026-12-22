<?php
include "../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Recruiter AI Dashboard</title>
    <link rel="stylesheet" href="../Design/Job-Reqruiter.css">
</head>
<body>

<div class="dashboard-card">

    <div class="top-header">
        <div class="header-title">
            <h2>Welcome Back</h2>
            <p>Login to access Recruiter AI Dashboard</p>
        </div>
    </div>

    <p class="login-message"><?php echo $Message; ?></p>

    <form method="post" action="" novalidate>
        <div class="form-group">
            <label for="username">UserName</label>
            <input type="text" id="username" name="username" class="form-input" placeholder="Enter your username" value="<?php echo htmlspecialchars($UserName); ?>">
            <div class="error-text"><?php echo $UserNameError; ?></div>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password">
            <div class="error-text"><?php echo $PasswordError; ?></div>
        </div>

        <div class="form-group">
            <label class="remember-label">
                <input type="checkbox" name="remember" id="remember" class="remember-checkbox" <?php if($Remember) echo "checked"; ?>> Remember Me
            </label>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-submit">Login</button>
        </div>
    </form>

    <div class="login-redirect">
        Don't have an account? <a href="Register.php">Register</a>
    </div>

</div>

</body>
</html>
