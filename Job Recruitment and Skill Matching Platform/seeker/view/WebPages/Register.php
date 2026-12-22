<?php include "../../controller/RegisterControl.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Job Seeker Registration</title>
    <link rel="stylesheet" href="../UI/Job-Seeker.css?v=2">
</head>
<body>

    <div class="topbar">
        <h3>✔ skillmatch</h3>
    </div>

    <div class="page-title">
        <span class="role">Job Seeker</span>
        <h1>Create your account</h1>
    </div>
    <?php if($RegisterError!=""){ ?>
        <div class="warning"> <?php echo $RegisterError; ?></div>
    <?php } ?>

    <form onsubmit="return collect_data()" action="" method="post">

        <div class="frame">

            <!-- Personal information -->
            <fieldset class="section">
                <legend> Personal information </legend>
                <table>
                    <tr>
                        <td> <label for="FirstName"> First name : </label> </td>
                        <td>
                            <input type="text" id="FirstName" name="fname" value="<?php echo htmlspecialchars($fname); ?>" placeholder="Enter Your First Name">
                            <p class="error" id="FirstNameError"><?php echo $FnameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="LastName"> Last name : </label> </td>
                        <td>
                            <input type="text" id="LastName" name="lname" value="<?php echo htmlspecialchars($lname); ?>" placeholder="Enter Your Last Name">
                            <p class="error" id="LastNameError"><?php echo $LnameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="Email"> Email : </label> </td>
                        <td>
                            <input type="email" id="Email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Enter Your Email">
                            <p class="error" id="EmailError"><?php echo $EmailError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="Phone"> Phone : </label> </td>
                        <td>
                            <input type="text" id="Phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="01XXXXXXXXX">
                            <p class="error" id="PhoneError"><?php echo $PhoneError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="Location"> Preferred location : </label> </td>
                        <td>
                            <select id="Location" name="place">
                                <option value=""> Select Location </option>
                                <option value="Dhaka" <?php if($place=="Dhaka") echo "selected"; ?>> Dhaka </option>
                                <option value="Chattogram" <?php if($place=="Chattogram") echo "selected"; ?>> Chattogram </option>
                                <option value="Khulna" <?php if($place=="Khulna") echo "selected"; ?>> Khulna </option>
                                <option value="Rajshahi" <?php if($place=="Rajshahi") echo "selected"; ?>> Rajshahi </option>
                                <option value="Sylhet" <?php if($place=="Sylhet") echo "selected"; ?>> Sylhet </option>
                                <option value="Remote" <?php if($place=="Remote") echo "selected"; ?>> Remote </option>
                                <option value="Barishal" <?php if($place=="Barishal") echo "selected"; ?>> Barishal </option>
                                <option value="Mymensingh" <?php if($place=="Mymensingh") echo "selected"; ?>> Mymensingh </option>
                            </select>
                            <p class="error" id="LocationError"><?php echo $LocError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="About"> About me : </label> </td>
                        <td>
                            <textarea id="About" rows="4" style="resize: none;" name="about"><?php echo htmlspecialchars($about); ?></textarea>
                            <p class="error" id="AboutError"><?php echo $AboutError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <!-- Education and experience -->
            <fieldset class="section">
                <legend> Education &amp; experience </legend>
                <table>
                    <tr>
                        <td> <label for="Degree"> Degree : </label> </td>
                        <td>
                            <select id="Degree" name="degree">
                                <option value=""> Select Degree </option>
                                <option value="BSc in CSE" <?php if($degree=="BSc in CSE") echo "selected"; ?>> BSc in Computer Science &amp; Engineering </option>
                                <option value="BSc in SWE" <?php if($degree=="BSc in SWE") echo "selected"; ?>> BSc in Software Engineering </option>
                                <option value="BSc in EEE" <?php if($degree=="BSc in EEE") echo "selected"; ?>> BSc in Electrical &amp; Electronic Engineering </option>
                                <option value="BBA" <?php if($degree=="BBA") echo "selected"; ?>> BBA </option>
                                <option value="Other" <?php if($degree=="Other") echo "selected"; ?>> Other </option>
                            </select>
                            <input type="text" id="Otherdeg" name="otherdeg" value="<?php echo htmlspecialchars($otherdeg); ?>" class="<?php echo $degree=="Other" ? "" : "hidden"; ?>">
                            <p class="error" id="DegreeError"><?php echo $DegreeError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="Institution"> Institution : </label> </td>
                        <td>
                            <input type="text" name="institution" id="Institution" value="<?php echo htmlspecialchars($institution); ?>" placeholder="Enter Your University">
                            <p class="error" id="InstitutionError"><?php echo $InstitutionError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="PassingYear"> Passing year : </label> </td>
                        <td>
                            <input type="number" name="passingyear" id="PassingYear" value="<?php echo htmlspecialchars($passingyear); ?>" placeholder="e.g. 2025">
                            <p class="error" id="PassingYearError"><?php echo $PassingYearError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="CGPA"> CGPA : </label> </td>
                        <td>
                            <input type="number" name="cgpa" id="CGPA" step="0.01" value="<?php echo htmlspecialchars($cgpa); ?>" placeholder="e.g. 3.45">
                            <p class="error" id="CGPAError"><?php echo $CgpaError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label for="Experience"> Experience : </label> </td>
                        <td>
                            <select id="Experience" name="expr">
                                <option value="Fresher" <?php if($expr=="Fresher") echo "selected"; ?>> Fresher (0 years) </option>
                                <option value="1 year" <?php if($expr=="1 year") echo "selected"; ?>> 1 year </option>
                                <option value="2 years" <?php if($expr=="2 years") echo "selected"; ?>> 2 years </option>
                                <option value="3+ years" <?php if($expr=="3+ years") echo "selected"; ?>> 3+ years </option>
                            </select>
                            <p class="error" id="ExperienceError"><?php echo $ExperienceError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td> <label> Skills : </label> </td>
                        <td class="checks">
                            <input type="checkbox" name="skill[]" value="HTML" <?php if(in_array("HTML", $skill)) echo "checked"; ?>> HTML
                            <input type="checkbox" name="skill[]" value="CSS" <?php if(in_array("CSS", $skill)) echo "checked"; ?>> CSS
                            <input type="checkbox" name="skill[]" value="JavaScript" <?php if(in_array("JavaScript", $skill)) echo "checked"; ?>> JavaScript
                            <br>
                            <input type="checkbox" name="skill[]" value="SQL" <?php if(in_array("SQL", $skill)) echo "checked"; ?>> SQL
                            <input type="checkbox" name="skill[]" value="Git" <?php if(in_array("Git", $skill)) echo "checked"; ?>> Git
                            <input type="checkbox" name="skill[]" value="Python" <?php if(in_array("Python", $skill)) echo "checked"; ?>> Python
                            <input type="checkbox" name="skill[]" value="Others" id="Skills" <?php if(in_array("Others", $skill)) echo "checked"; ?>> Others
                            <input type="text" id="OtherSkills" name="otherskills" value="<?php echo htmlspecialchars($otherskills); ?>" class="<?php echo in_array("Others", $skill) ? "" : "hidden"; ?>">
                            <p class="error" id="SkillError"><?php echo $SkillError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

        </div>

        <!-- Account -->
        <fieldset class="section account">
            <legend> Account </legend>
            <table>
                <tr>
                    <td> <label for="Username"> Username : </label> </td>
                    <td>
                        <input type="text" name="username" id="Username" value="<?php echo htmlspecialchars($username); ?>" placeholder="Choose a Username">
                        <p class="error" id="UsernameError"><?php echo $UsernameError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td> <label for="Password"> Password : </label> </td>
                    <td>
                        <input type="password" name="password" id="Password" placeholder="At least 8 characters">
                        <p class="error" id="PasswordError"><?php echo $PasswordError; ?></p>
                        
                    </td>
                </tr>
                <tr>
                    <td> <label for="ConfirmPassword"> Confirm password : </label> </td>
                    <td>
                        <input type="password" name="confirmpass" id="ConfirmPassword" placeholder="Type Password Again">
                        <p class="error" id="ConfirmPasswordError"><?php echo $ConfirmPasswordError; ?></p>
                        <input type="checkbox" id="ShowPass" onclick="showPassword()">
                        <label for="ShowPass">Show password</label>
                    </td>
                </tr>
            </table>

            <button type="submit" class="btn blue">Register</button>
            <button type="reset" class="btn white">Reset</button>

            <p class="link-text">
                Already have an account? <a href="login.php">Login</a> ·
                <a href="../../../index.html">&larr; Back</a>
            </p>
        </fieldset>

    </form>

    <script src="../Job-Seeker.js?v=3"></script>

</body>
</html>