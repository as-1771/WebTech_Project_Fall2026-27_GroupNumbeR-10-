<?php include "../../controller/JobDetailsControl.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Details - SkillMatch</title>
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
      <a href="jobs.php" class="active"><span></span> Find jobs</a>
      <a href="saved-jobs.php"><span></span> Saved jobs</a>
      <a href="applications.php"><span>✓</span> Applications <span class="count">12</span></a>
    </div>

    <div class="user">
      <div class="avatar" id="userAvatar">RU</div>
      <div>
        <b id="userName"><?php echo $username; ?></b><br>
        <a href="#" onclick="logout()">Log out</a>
      </div>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main">
    <a href="seeker-dashboard.php" class="back">← Back to jobs</a>

    <?php if($ApplyError!=""){ ?>
        <div class="warning"><?php echo $ApplyError; ?></div>
    <?php } ?>
    <?php if($ApplyMessage!=""){ ?>
        <p class="success"><b><?php echo $ApplyMessage; ?></b></p>
    <?php } ?>

    <div class="row">

      <!-- left side -->
      <div class="column big">

        <div class="box">
          <div class="job-head">
            <div class="company-logo bg-pink">JOB</div>
            <div>
              <h1><?php echo htmlspecialchars($job["title"]); ?></h1>
              <p class="grey">Posted by <?php echo htmlspecialchars($job["username"]); ?> · <?php echo htmlspecialchars($job["location"]); ?> · <?php echo $job["vacancy"]; ?> vacancy</p>
            </div>
          </div>

          <div class="facts">
            <div class="fact"><p>Salary</p><b>৳<?php echo htmlspecialchars($job["salary"]); ?></b></div>
            <div class="fact"><p>Type</p><b><?php echo htmlspecialchars($job["job_type"]); ?></b></div>
            <div class="fact"><p>Experience</p><b><?php echo htmlspecialchars($job["experience"]); ?> years</b></div>
            <div class="fact"><p>Deadline</p><b><?php echo $job["deadline"]; ?></b></div>
          </div>

          <h3>About the role</h3>
          <p><?php echo htmlspecialchars($job["description"]); ?></p>
        </div>

        <div class="box">
          <h2>Skill comparison</h2>
          <p class="grey"><?php echo $have; ?> of <?php echo count($jobSkills); ?> required skills · <b><?php echo $match; ?>%</b></p>

          <?php foreach($jobSkills as $skill) { ?>
            <?php if(str_contains($mySkills, strtolower(trim($skill)))) { ?>
              <div class="skill-row have"><?php echo htmlspecialchars(trim($skill)); ?> <span>✓ You have it</span></div>
            <?php } else { ?>
              <div class="skill-row need"><?php echo htmlspecialchars(trim($skill)); ?> <span>✕ Missing</span></div>
            <?php } ?>
          <?php } ?>
        </div>

      </div>

      <!-- right side -->
      <div class="column small">

        <div class="blue-box score-box">
          <span class="small-title">OVERALL MATCH</span>
          <div class="big-ring" style="background: conic-gradient(white <?php echo $match; ?>%, rgba(255,255,255,0.2) 0)">
            <span><?php echo $match; ?>%</span>
          </div>

          <?php if($applied) { ?>
            <button class="btn btn-green full-width" disabled>✓ Applied</button>
          <?php } else { ?>
            <form action="" method="post">
              <input type="hidden" name="job_id" value="<?php echo $job["id"]; ?>">
              <button type="submit" name="apply" class="btn btn-white full-width">Apply now</button>
            </form>
          <?php } ?>

          <form action="" method="post">
            <input type="hidden" name="job_id" value="<?php echo $job["id"]; ?>">
            <?php if($saved) { ?>
              <button type="submit" name="unsave" class="btn btn-line full-width">Saved (click to remove)</button>
            <?php } else { ?>
              <button type="submit" name="save" class="btn btn-line full-width">Save job</button>
            <?php } ?>
          </form>
        </div>

      </div>

    </div>
  </div>

</div>

<script src="../Job-Seeker.js?v=4"></script>
</body>
</html>