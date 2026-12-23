<?php include "../../controller/SeekerProfileControl.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile - SkillMatch</title>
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
      <a href="seeker-profile.php" class="active"><span></span> My profile</a>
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
    <!-- cover with name -->
    <div class="cover">
      <div class="cover-top"></div>
      <div class="cover-bottom">
        <div class="person">
          <div class="avatar big-avatar" id="profileAvatar">RU</div>
          <div>
            <h1 id="profileName"><?php echo htmlspecialchars($fname); ?> <?php echo htmlspecialchars($lname); ?></h1>
            <p class="grey" id="profileInfo"><?php echo htmlspecialchars($degree == "Other" ? $otherdeg : $degree); ?> · <?php echo htmlspecialchars($place); ?></p>
          </div>
        </div>
        <div class="strength">
          Profile strength <b>82%</b>
          <div class="bar"><div class="fill" style="width: 82%"></div></div>
        </div>
      </div>
    </div>

    <?php if($ProfileError!=""){ ?>
        <div class="warning"><?php echo $ProfileError; ?></div>
    <?php } ?>
    <?php if($ProfileSuccess!=""){ ?>
        <p class="success"><b><?php echo $ProfileSuccess; ?></b></p>
    <?php } ?>

    <form onsubmit="return checkProfile()" action="" method="post">

      <!-- Personal and Education side by side -->
      <div class="frame">

        <fieldset class="personal">
          <legend>Personal information</legend>
          <div class="form-grid">
            <div class="input-group">
              <label for="FirstName">First name</label>
              <input type="text" id="FirstName" name="fname" value="<?php echo htmlspecialchars($fname); ?>">
              <p class="error" id="FirstNameError"><?php echo $FnameError; ?></p>
            </div>
            <div class="input-group">
              <label for="LastName">Last name</label>
              <input type="text" id="LastName" name="lname" value="<?php echo htmlspecialchars($lname); ?>">
              <p class="error" id="LastNameError"><?php echo $LnameError; ?></p>
            </div>
            <div class="input-group wide">
              <label for="Email">Email</label>
              <input type="email" id="Email" value="<?php echo htmlspecialchars($email); ?>" readonly>
            </div>
            <div class="input-group">
              <label for="Phone">Phone</label>
              <input type="text" id="Phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="01XXXXXXXXX">
              <p class="error" id="PhoneError"><?php echo $PhoneError; ?></p>
            </div>
            <div class="input-group">
              <label for="Location">Preferred location</label>
              <select id="Location" name="place">
                <option value="">Select Location</option>
                <option value="Dhaka" <?php if($place=="Dhaka") echo "selected"; ?>>Dhaka</option>
                <option value="Chattogram" <?php if($place=="Chattogram") echo "selected"; ?>>Chattogram</option>
                <option value="Khulna" <?php if($place=="Khulna") echo "selected"; ?>>Khulna</option>
                <option value="Rajshahi" <?php if($place=="Rajshahi") echo "selected"; ?>>Rajshahi</option>
                <option value="Sylhet" <?php if($place=="Sylhet") echo "selected"; ?>>Sylhet</option>
                <option value="Remote" <?php if($place=="Remote") echo "selected"; ?>>Remote</option>
                <option value="Barishal" <?php if($place=="Barishal") echo "selected"; ?>>Barishal</option>
                <option value="Mymensingh" <?php if($place=="Mymensingh") echo "selected"; ?>>Mymensingh</option>
              </select>
              <p class="error" id="LocationError"><?php echo $LocError; ?></p>
            </div>
            <div class="input-group wide">
              <label for="About">About me</label>
              <textarea id="About" name="about" rows="3"><?php echo htmlspecialchars($about); ?></textarea>
              <p class="error" id="AboutError"><?php echo $AboutError; ?></p>
            </div>
          </div>
        </fieldset>

        <fieldset class="edu">
          <legend>Education &amp; experience</legend>
          <div class="form-grid">
            <div class="input-group wide">
              <label for="Degree">Degree</label>
              <select id="Degree" name="degree">
                <option value="">Select Degree</option>
                <option value="BSc in CSE" <?php if($degree=="BSc in CSE") echo "selected"; ?>>BSc in Computer Science &amp; Engineering</option>
                <option value="BSc in SWE" <?php if($degree=="BSc in SWE") echo "selected"; ?>>BSc in Software Engineering</option>
                <option value="BSc in EEE" <?php if($degree=="BSc in EEE") echo "selected"; ?>>BSc in Electrical &amp; Electronic Engineering</option>
                <option value="BBA" <?php if($degree=="BBA") echo "selected"; ?>>BBA</option>
                <option value="Other" <?php if($degree=="Other") echo "selected"; ?>>Other</option>
              </select>
              <input type="text" id="Otherdeg" name="otherdeg" value="<?php echo htmlspecialchars($otherdeg); ?>" class="<?php echo $degree=="Other" ? "" : "hidden"; ?>">
              <p class="error" id="DegreeError"><?php echo $DegreeError; ?></p>
            </div>
            <div class="input-group wide">
              <label for="Institution">Institution</label>
              <input type="text" id="Institution" name="institution" value="<?php echo htmlspecialchars($institution); ?>">
              <p class="error" id="InstitutionError"><?php echo $InstitutionError; ?></p>
            </div>
            <div class="input-group">
              <label for="PassingYear">Passing year</label>
              <input type="number" id="PassingYear" name="passingyear" value="<?php echo htmlspecialchars($passingyear); ?>">
              <p class="error" id="PassingYearError"><?php echo $PassingYearError; ?></p>
            </div>
            <div class="input-group">
              <label for="CGPA">CGPA</label>
              <input type="text" id="CGPA" name="cgpa" value="<?php echo htmlspecialchars($cgpa); ?>">
              <p class="error" id="CGPAError"><?php echo $CgpaError; ?></p>
            </div>
            <div class="input-group wide">
              <label for="Experience">Experience</label>
              <select id="Experience" name="expr">
                <option value="Fresher" <?php if($expr=="Fresher") echo "selected"; ?>>Fresher (0 years)</option>
                <option value="1 year" <?php if($expr=="1 year") echo "selected"; ?>>1 year</option>
                <option value="2 years" <?php if($expr=="2 years") echo "selected"; ?>>2 years</option>
                <option value="3+ years" <?php if($expr=="3+ years") echo "selected"; ?>>3+ years</option>
              </select>
              <p class="error" id="ExperienceError"><?php echo $ExperienceError; ?></p>
            </div>
          </div>
        </fieldset>

      </div>

      <!-- skills -->
      <fieldset class="skills-box">
        <legend>Skills</legend>

        <div class="tags">
          <?php $skillList=explode(",", $skills); ?>
          <?php foreach($skillList as $skill) { ?>
            <span class="tag"><?php echo htmlspecialchars(trim($skill)); ?></span>
          <?php } ?>
        </div>

        <div class="input-group skills-box">
          <label for="SkillsText">Your skills (separate with commas)</label>
          <input type="text" id="SkillsText" name="skills" value="<?php echo htmlspecialchars($skills); ?>" placeholder="HTML, CSS, SQL">
          <p class="error" id="SkillError"><?php echo $SkillError; ?></p>
        </div>
      </fieldset>

      <div class="buttons">
        <button type="submit" class="btn btn-blue">Save changes</button>
        <button type="reset" class="btn btn-white">Reset</button>
      </div>

    </form>
  </div>

</div>

<script src="../Job-Seeker.js?v=4"></script>
</body>
</html>