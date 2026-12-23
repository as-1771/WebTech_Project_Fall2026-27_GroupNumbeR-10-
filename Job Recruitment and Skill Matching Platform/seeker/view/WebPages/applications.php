<?php include "../../controller/ApplicationsControl.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Applications - SkillMatch</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../UI/Job-Seeker.css?v=2">
</head>
<body>

<div class="page">

  <!-- SIDEBAR  -->
  <div class="sidebar">
    <a href="seeker-dashboard.php" class="logo-text">✔ skillmatch</a>

    <div class="menu">
      <a href="seeker-dashboard.php"><span></span> Dashboard</a>
      <a href="seeker-profile.php"><span></span> My profile</a>
      <a href="resume.php"><span></span> Resume analyzer</a>
      <a href="jobs.php"><span></span> Find jobs</a>
      <a href="saved-jobs.php"><span></span> Saved jobs</a>
      <a href="applications.php" class="active"><span>✓</span> Applications <span class="count"><?php echo count($apps); ?></span></a>
    </div>

    <div class="user">
      <div class="avatar" id="userAvatar">RU</div>
      <div>
        <b id="userName"><?php echo $username; ?></b><br>
        <a href="../../controller/LogoutControl.php">Log out</a>
      </div>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main">
    <div class="page-title">
      <h1>My applications</h1>
      <p>Click an application to see where it stands.</p>
    </div>

    <div class="row">

      <!-- list of applications -->
      <div class="box big">
        <div class="job-list">

          <?php foreach($apps as $app) { ?>
          <button class="app-btn" onclick="showApp(this, '<?php echo htmlspecialchars($app["job"]["title"]); ?>', 'Posted by <?php echo htmlspecialchars($app["job"]["username"]); ?>', '<?php echo $app["status"]; ?>')">
            <div class="company-logo bg-blue">JOB</div>
            <div class="job-info">
              <b><?php echo htmlspecialchars($app["job"]["title"]); ?></b>
              <p class="grey"><?php echo htmlspecialchars($app["job"]["location"]); ?> · applied <?php echo $app["applied_at"]; ?></p>
            </div>
            <span class="label <?php echo $app["label"]; ?>"><?php echo $app["status"]; ?></span>
          </button>
          <?php } ?>

          <?php if(count($apps)==0) { ?>
            <p class="grey">You have not applied for any job yet.</p>
          <?php } ?>

        </div>
      </div>

      <!-- status timeline -->
      <div class="box small">
        <span class="small-title">STATUS TIMELINE</span>
        <h2 id="appTitle">Your application</h2>
        <p class="grey" id="appCompany">Click an application on the left</p>

        <!-- this part is rebuilt by JavaScript when you click an application -->
        <div class="timeline" id="timeline"></div>

      </div>

    </div>
  </div>

</div>

<script src="../Job-Seeker.js?v=4"></script>
</body>
</html>