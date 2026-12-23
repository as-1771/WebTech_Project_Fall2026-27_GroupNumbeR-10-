<?php include "../../controller/DashboardControl.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - SkillMatch</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../UI/Job-Seeker.css?v=2">
</head>
<body>

<div class="page">

  <!-- SIDEBAR  -->
  <div class="sidebar">
    <a href="seeker-dashboard.php" class="logo-text">✔ skillmatch</a>

    <div class="menu">
      <a href="seeker-dashboard.php" class="active"><span></span> Dashboard</a>
      <a href="seeker-profile.php"><span></span> My profile</a>
      <a href="resume.php"><span></span> Resume analyzer</a>
      <a href="jobs.php"><span></span> Find jobs</a>
      <a href="saved-jobs.php"><span></span> Saved jobs</a>
      <a href="applications.php"><span>✓</span> Applications <span class="count">12</span></a>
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
    <div class="title-row">
      <div class="page-title">
        <p id="todayDate">Friday, 23 Oct</p>
        <h1 id="welcomeText">Welcome back, <?php echo $username; ?></h1>
      </div>
      <a href="resume.php" class="btn btn-blue">+ Upload resume</a>
    </div>

    <div class="row">

      <!-- best match box -->
      <?php if($best!=null) { ?>
      <div class="blue-box best-match">
        <div class="circle"></div>
        <span class="badge">BEST MATCH TODAY</span>
        <h2><?php echo $best["title"]; ?></h2>
        <p><?php echo $best["job_type"]; ?> ·<?php echo $best["location"]; ?> · ৳<?php echo $best["salary"]; ?></p>

        <div class="score-line">
          <div class="big-number"><?php echo $best["match"]; ?>%</div>
          <div class="tags">
            <?php $bestSkills=explode(",", $best["skills"]); ?>
            <?php foreach($bestSkills as $skill) { ?>
              <span class="tag"><?php echo $skill; ?></span>
            <?php } ?>
          </div>
        </div>

        <a href="job-details.php?id=<?php echo $best["id"]; ?>" class="btn btn-white">View &amp; apply →</a>
      </div>
      <?php } ?>

      <!-- 4 small stat boxes -->
      <div class="stats">
        <a href="applications.php" class="stat"><p>Applied</p><h3>12</h3></a>
        <a href="applications.php" class="stat"><p>Shortlisted</p><h3 class="green-text">3</h3></a>
        <a href="jobs.php" class="stat"><p>Avg match</p><h3>71%</h3></a>
        <a href="seeker-profile.php" class="stat"><p>Skills to learn</p><h3 class="orange-text">4</h3></a>
      </div>

    </div>

    <div class="row">

      <!-- recommended jobs -->
      <div class="box big">
        <div class="title-row">
          <h2>Recommended for you</h2>
          <a href="jobs.html">See all</a>
        </div>

        <div class="job-list">
          <?php foreach($jobs as $job) { ?>
          <a href="job-details.php?id=<?php echo $job["id"]; ?>" class="job-row">
            <div class="company-logo bg-blue">JOB</div>
            <div class="job-info">
              <b><?php echo $job["title"]; ?></b>
              <p class="grey"><?php echo $job["job_type"]; ?> ·<?php echo $job["location"]; ?> · tk<?php echo $job["salary"]; ?></p>
            </div>
            <div class="ring" style="background: conic-gradient(#3B5BDB <?php echo $job["match"]; ?>%, #E2E7F3 0)"><span><?php echo $job["match"]; ?></span></div>
          </a>
          <?php } ?>
        </div>
      </div>

      <!-- skill tip -->
      <div class="dark-box small">
        <span class="small-title">SKILL TIP</span>
        <p>Learning <b>SQL</b> lifts your match on <b>7 jobs</b>.</p>
        <a href="seeker-profile.php" class="btn btn-yellow">Update my skills</a>

        <div class="update">
          <small>Latest update</small>
          <p><b>Shortlisted · Frontend Developer</b></p>
          <a href="applications.php">Track application →</a>
        </div>
      </div>

    </div>
  </div>

</div>

<script src="../Job-Seeker.js?v=3"></script>
</body>
</html>