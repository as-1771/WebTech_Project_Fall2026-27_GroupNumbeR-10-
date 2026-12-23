<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillMatch</title>
    <link rel="stylesheet" href="admin/View/Design/indexDesign.css?v=2">
</head>
<body>

    <!-- Top bar -->
    <div class="topbar">
        <h3>✔ skillmatch</h3>
    </div>

    <!-- Heading -->
    <div class="header">
        <h1>Who are you?</h1>
        <p>Choose your user type to login or register.</p>
    </div>

    <!-- 4 user cards -->
    <div class="cards">

        <div class="card">
            <h2>Job Seeker</h2>
            <p>Find jobs that match your skills.</p>
            <button class="btn dark" onclick="window.location.href='seeker/view/WebPages/login.php'">Login</button>
            <button class="btn white" onclick="window.location.href='seeker/view/WebPages/Register.php'">Register</button>
        </div>

        <div class="card">
            <h2>Recruiter</h2>
            <p>Post jobs and find the right people.</p>
            <button class="btn green" onclick="window.location.href='recruiter/View/Page/Login.php'">Login</button>
            <button class="btn white" onclick="window.location.href='recruiter/View/Page/Register.php'">Register</button>
        </div>

        <div class="card">
            <h2>Customer Support</h2>
            <p>Help job seekers and recruiters with their problems.</p>
            <button class="btn orange" onclick="openPage('login.html', 'Customer Support')">Login</button>
            <button class="btn white" onclick="openPage('Customer-Support/Register.html', 'Customer Support')">Register</button>
        </div>

        <div class="card">
            <h2>Admin</h2>
            <p>Manage the whole platform.</p>
            <button class="btn blue" onclick="window.location.href='admin/View/Page/Login.php'">Login</button>
            <button class="btn white" onclick="window.location.href='admin/View/Page/Register.php'">Register</button>
        </div>

    </div>

    <p class="footer">Web Technology Project · Team of 4</p>

   

</body>
</html>
