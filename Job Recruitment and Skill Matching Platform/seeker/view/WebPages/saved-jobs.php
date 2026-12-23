<?php include "../../controller/SavedJobsControl.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saved Jobs - SkillMatch</title>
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
      <a href="saved-jobs.php" class="active"><span></span> Saved jobs</a>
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
        <h1>Saved jobs</h1>
        <p id="savedCount"><?php echo count($saved); ?> saved</p>
      </div>
      <a href="jobs.php" class="btn btn-white">Browse more jobs</a>
    </div>

    <!-- shown only when no jobs are left -->
    <?php if(count($saved)==0) { ?>
    <div class="box empty" id="emptyBox" style="display: block;">
      <h2>No saved jobs yet</h2>
      <p class="grey">Click Save on any job to keep it here.</p>
      <br>
      <a href="jobs.php" class="btn btn-blue">Find jobs</a>
    </div>
    <?php } ?>

    <div class="job-grid">

      <?php foreach($saved as $item) { ?>
      <div class="job-card saved-card">
        <div class="card-top">
          <div class="company-logo bg-blue">JOB</div>
          <form action="" method="post">
            <input type="hidden" name="job_id" value="<?php echo $item["job_id"]; ?>">
            <button type="submit" class="save-icon" title="Remove">✕</button>
          </form>
        </div>
        <div>
          <h3><?php echo htmlspecialchars($item["job"]["title"]); ?></h3>
          <p class="grey"><?php echo htmlspecialchars($item["job"]["location"]); ?> · <?php echo htmlspecialchars($item["job"]["job_type"]); ?></p>
        </div>
        <div class="card-bottom">
          <span>৳<?php echo htmlspecialchars($item["job"]["salary"]); ?></span>
          <span class="grey">Closes <?php echo $item["job"]["deadline"]; ?></span>
        </div>
        <div class="bar"><div class="fill" style="width: <?php echo $item["match"]; ?>%"></div></div>
        <div class="card-top">
          <b style="color: #3B5BDB"><?php echo $item["match"]; ?>% match</b>
          <a href="job-details.php?id=<?php echo $item["job_id"]; ?>" class="btn btn-black">Apply</a>
        </div>
      </div>
      <?php } ?>

    </div>
  </div>

</div>

<script src="../Job-Seeker.js?v=4"></script>
</body>
</html>