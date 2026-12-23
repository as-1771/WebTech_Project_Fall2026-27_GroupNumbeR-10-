<?php include "../../controller/JobsControl.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Find Jobs - SkillMatch</title>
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
        <a href="../../controller/LogoutControl.php">Log out</a>
      </div>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main">
    <!-- search area -->
    <div class="dark-box search-box">
      <h1>Find your next job</h1>
      <p>See how well each job matches your skills.</p>

      <div class="search-row">
        <input type="text" id="searchBox" placeholder="Search title, location or skill..." onkeyup="filterJobs()">
      </div>

      <div class="filters">
        <button class="filter-btn active" onclick="pickType(this, 'All')">All</button>
        <button class="filter-btn" onclick="pickType(this, 'Full-Time Job')">Full-Time</button>
        <button class="filter-btn" onclick="pickType(this, 'Part-Time Job')">Part-Time</button>
        <button class="filter-btn" onclick="pickType(this, 'Internship')">Internship</button>
      </div>
    </div>

    <div class="result-row">
      <b id="jobCount"><?php echo count($jobs); ?> jobs found</b>
      <span class="grey">Newest first</span>
    </div>

    <!-- job cards -->
    <div class="job-grid">

      <?php foreach($jobs as $job) { ?>
      <a href="job-details.php?id=<?php echo $job["id"]; ?>" class="job-card" data-type="<?php echo $job["job_type"]; ?>">
        <div class="card-top">
          <div class="company-logo bg-blue">JOB</div>
          <span class="label label-blue"><?php echo $job["match"]; ?>% match</span>
        </div>
        <div>
          <h3><?php echo htmlspecialchars($job["title"]); ?></h3>
          <p class="grey"><?php echo htmlspecialchars($job["location"]); ?> · <?php echo htmlspecialchars($job["job_type"]); ?></p>
        </div>
        <div class="tags">
          <?php $jobSkills=explode(",", $job["skills"]); ?>
          <?php foreach($jobSkills as $skill) { ?>
            <span class="tag-grey"><?php echo htmlspecialchars(trim($skill)); ?></span>
          <?php } ?>
        </div>
        <div class="card-bottom">
          <b>৳<?php echo htmlspecialchars($job["salary"]); ?></b>
          <span class="grey">Deadline <?php echo $job["deadline"]; ?></span>
        </div>
      </a>
      <?php } ?>

    </div>
  </div>

</div>

<script src="../Job-Seeker.js?v=4"></script>
</body>
</html>