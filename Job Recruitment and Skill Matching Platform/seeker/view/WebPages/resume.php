<?php include "../../controller/ResumeControl.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resume Analyzer - SkillMatch</title>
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
      <a href="resume.php" class="active"><span></span> Resume analyzer</a>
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
    <div class="page-title">
      <h1>Resume analyzer</h1>
      <p>Upload your resume PDF and check the skills in your profile.</p>
    </div>

    <?php if($ResumeError!=""){ ?>
        <div class="warning"><?php echo $ResumeError; ?></div>
    <?php } ?>
    <?php if($ResumeMessage!=""){ ?>
        <p class="success"><b><?php echo $ResumeMessage; ?></b></p>
    <?php } ?>

    <div class="row">

      <!-- upload area -->
      <form class="box small upload-box" action="" method="post" enctype="multipart/form-data">
        <label for="resumeFile" class="drop-area">
          <div class="upload-icon">↑</div>
          <b>Choose your resume</b>
          <span class="grey">Click to browse · PDF up to 5 MB</span>
        </label>
        <input type="file" id="resumeFile" name="resume" accept=".pdf" onchange="showFileName()">

        <div class="file-row">
          <div class="pdf-icon">PDF</div>
          <div class="file-name">
            <?php if($resume!="") { ?>
              <b id="fileName"><?php echo htmlspecialchars($resume); ?></b>
              <div class="bar"><div class="fill fill-green" style="width: 100%"></div></div>
            <?php } else { ?>
              <b id="fileName">No resume uploaded yet</b>
            <?php } ?>
          </div>
          <?php if($resume!="") { ?>
            <a href="../../uploads/<?php echo $resume; ?>" target="_blank" class="green-text"><b>View</b></a>
          <?php } ?>
        </div>

        <button type="submit" name="upload" class="btn btn-blue">Upload resume</button>
      </form>

      <!-- skills from seeker_usertb -->
      <form class="box big" action="" method="post" onsubmit="return collectSkills()">
        <div class="title-row">
          <h2>Detected skills</h2>
          <span><b id="skillCount"><?php echo count($skillList); ?></b> selected</span>
        </div>
        <p class="grey">These skills come from your profile. Click a skill to keep it or remove it.</p>
        <br>

        <div class="tags">
          <?php foreach($skillList as $skill) { ?>
            <button type="button" class="skill-btn on" onclick="toggleSkill(this)">✓ <?php echo htmlspecialchars(trim($skill)); ?></button>
          <?php } ?>
        </div>

        <input type="hidden" name="skills" id="skillsInput">

        <div class="buttons">
          <button type="submit" name="saveskills" class="btn btn-blue">Save to profile</button>
          <a href="jobs.php" class="btn btn-white">See matching jobs →</a>
        </div>
      </form>

    </div>
  </div>

</div>

<script src="../Job-Seeker.js?v=6"></script>
</body>
</html>