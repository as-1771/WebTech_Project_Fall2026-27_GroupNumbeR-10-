<?php require_once __DIR__ . "/../../Controller/DashboardController.php"; ?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Stylesheet" href="../Design/Admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../Admin.js" defer></script>
    <title>Admin Control Dashboard</title>
</head>
<body>
    <div class="dashboard-layout">
        <div class="sidebar">
            <div class="sidebar-header">
                <p class="sidebar-title">Admin <span>Dashboard</span></p>
            </div>
            <div class="sidebar-menu">
                <a href="#" class="nav-link active" data-section="overview">Overview Hub</a>
                <a href="#" class="nav-link" data-section="users">Users Management</a>
                <a href="#" class="nav-link" data-section="jobs">Job Postings</a>
                <a href="#" class="nav-link" data-section="reports">Reports Hub</a>
                <a href="#" class="nav-link" data-section="skills">AI Taxonomy</a>
                <a href="#" class="nav-link" data-section="account">Account Profile</a>
                <a href="../../Controller/LogoutController.php" class="nav-link logout-link">Logout</a>
            </div>
        </div>

        <div class="main-content">
            <div class="header">
                <h1> Job Recruitment Platform </h1>
            </div>

            <fieldset id="overview" class="tab-content active-section">
                <legend> Platform Metrics & AI Performance </legend>
                <table>
                    <tr>
                        <td width="20%">
                            <div class="card-box card-blue">
                                Total Registered Users<br><h2><?php echo $total_user_count; ?></h2>
                            </div>
                        </td>
                        <td width="20%">
                            <div class="card-box card-green">
                                Active Job Postings<br><h2><?php echo $total_job_count; ?></h2>
                            </div>
                        </td>
                        <td width="20%">
                            <div class="card-box card-red">
                                Total Recruiters<br><h2><?php echo $total_recruiter_count; ?></h2>
                            </div>
                        </td>
                        <td width="20%">
                            <div class="card-box card-orange">
                                Total Job Seeker<br><h2><?php echo $total_seeker_count; ?></h2>
                            </div>
                        </td>
                        <td width="20%">
                            <div class="card-box card-purple">
                                Total Admins<br><h2><?php echo $total_admin_count; ?></h2>
                            </div>
                        </td>
                    </tr>
                </table>
                <br>
                <div class="chart-box">
                    <h3 class="chart-title">Platform Statistics Overview</h3>
                    <div class="chart-area">
                        <input type="hidden" id="total_user_count" value="<?php echo $total_user_count; ?>">
                        <input type="hidden" id="total_job_count" value="<?php echo $total_job_count; ?>">
                        <input type="hidden" id="total_seeker_count" value="<?php echo $total_seeker_count; ?>">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>
            </fieldset>

            <fieldset id="users" class="tab-content">
                <legend> User Accounts Control </legend>
                <div class="filter-box">
                    <label for="roleFilter" class="filter-label">Filter by Role:</label>
                    <select id="roleFilter" class="filter-select">
                        <option value="All">All Roles</option>
                        <option value="Job Seeker">Job Seeker</option>
                        <option value="Employer">Employer</option>
                    </select>
                </div>
                <table class="data-table" id="userTable">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Account Role</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $serial = 1; ?>
                        <?php foreach ($all_users as $user) { ?>
                        <tr class="user-row" data-role="<?php echo htmlspecialchars($user['role']); ?>"
                            data-name="<?php echo htmlspecialchars($user['name']); ?>"
                            data-email="<?php echo htmlspecialchars($user['email']); ?>"
                            data-phone="<?php echo htmlspecialchars($user['phone']); ?>"
                            data-location="<?php echo htmlspecialchars($user['location'] ?? ''); ?>"
                            data-about="<?php echo htmlspecialchars($user['about'] ?? ''); ?>"
                            data-degree="<?php echo htmlspecialchars($user['degree'] ?? ''); ?>"
                            data-institution="<?php echo htmlspecialchars($user['institution'] ?? ''); ?>"
                            data-passing-year="<?php echo htmlspecialchars($user['passing_year'] ?? ''); ?>"
                            data-cgpa="<?php echo htmlspecialchars($user['cgpa'] ?? ''); ?>"
                            data-experience="<?php echo htmlspecialchars($user['experience'] ?? ''); ?>"
                            data-skills="<?php echo htmlspecialchars($user['skills'] ?? ''); ?>"
                            data-created-at="<?php echo htmlspecialchars($user['created_at'] ?? ''); ?>"
                            data-designation="<?php echo htmlspecialchars($user['designation'] ?? ''); ?>">
                            <td><a href="#" class="user-id-text">USR-<?php echo $serial; ?></a></td>
                            <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['role']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><span class="badge-active">Active</span></td>
                            <td>
                                <form method="POST" action="">
                                    <input type="hidden" name="remove_id" value="<?php echo $user['id']; ?>">
                                    <input type="hidden" name="remove_role" value="<?php echo htmlspecialchars($user['role']); ?>">
                                    <input type="hidden" name="remove_username" value="<?php echo htmlspecialchars($user['username']); ?>">
                                    <button type="submit" name="remove_user" class="btn-action-small btn-danger remove-user-btn" data-user-name="<?php echo htmlspecialchars($user['name']); ?>">Remove</button>
                                </form>
                            </td>
                        </tr>
                        <?php $serial++; ?>
                        <?php } ?>
                    </tbody>
                </table>
                <br>
                <div id="userDetailsBox" class="user-details-box">
                    <h3 id="detailTitle" class="detail-title">User Profile Details</h3>
                    <div id="detailContent"></div>
                </div>
            </fieldset>

            <fieldset id="jobs" class="tab-content">
                <legend> Job Offer Moderation </legend>
                <div class="filter-box">
                    <label for="jobTypeFilter" class="filter-label">Filter by Job Type:</label>
                    <select id="jobTypeFilter" class="filter-select">
                        <option value="All">All Types</option>
                        <option value="Full-Time Job">Full-Time Job</option>
                        <option value="Part-Time Job">Part-Time Job</option>
                        <option value="Internship">Internship</option>
                    </select>
                </div>
                <table class="data-table" id="jobTable">
                    <thead>
                        <tr>
                            <th>Job ID</th>
                            <th>Job Title</th>
                            <th>Posted By</th>
                            <th>Job Type</th>
                            <th>Vacancy</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $job_serial = 1; ?>
                        <?php foreach ($all_jobs as $job) { ?>
                        <tr class="job-row" data-type="<?php echo htmlspecialchars($job['job_type']); ?>"
                            data-username="<?php echo htmlspecialchars($job['username']); ?>"
                            data-title="<?php echo htmlspecialchars($job['title']); ?>"
                            data-location="<?php echo htmlspecialchars($job['location']); ?>"
                            data-salary="<?php echo htmlspecialchars($job['salary']); ?>"
                            data-vacancy="<?php echo htmlspecialchars($job['vacancy']); ?>"
                            data-experience="<?php echo htmlspecialchars($job['experience']); ?>"
                            data-deadline="<?php echo htmlspecialchars($job['deadline']); ?>"
                            data-skills="<?php echo htmlspecialchars($job['skills']); ?>"
                            data-description="<?php echo htmlspecialchars($job['description']); ?>">
                            <td><a href="#" class="job-id-text">JOB-<?php echo $job_serial; ?></a></td>
                            <td><strong><?php echo htmlspecialchars($job['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($job['username']); ?></td>
                            <td><?php echo htmlspecialchars($job['job_type']); ?></td>
                            <td><?php echo htmlspecialchars($job['vacancy']); ?></td>
                            <td>
                                <form method="POST" action="">
                                    <input type="hidden" name="remove_job_id" value="<?php echo $job['id']; ?>">
                                    <button type="submit" name="remove_job" class="btn-action-small btn-danger remove-job-btn" data-job-title="<?php echo htmlspecialchars($job['title']); ?>">Remove</button>
                                </form>
                            </td>
                        </tr>
                        <?php $job_serial++; ?>
                        <?php } ?>
                    </tbody>
                </table>
                <br>
                <div id="jobDetailsBox" class="job-details-box">
                    <h3 id="jobDetailTitle" class="job-detail-title">Job Description & Details</h3>
                    <div id="jobDetailContent"></div>
                </div>
            </fieldset>

            <fieldset id="reports" class="tab-content">
                <legend> User Reports & Safety Flags </legend>
                <table class="data-table">
                    <tr>
                        <th>Report ID</th>
                        <th>Target Entity</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Resolution Action</th>
                    </tr>
                    <tr class="report-row" data-report-id="REP-1">
                        <td><a href="#" class="report-id-text">REP-1</a></td>
                        <td><strong>Job Post #JOB-502</strong></td>
                        <td>Inaccurate Job Requirements Offered</td>
                        <td><span class="badge-pending">Open Report</span></td>
                        <td><button class="btn-action-small action-btn" data-action-message="Report Marked Resolved">Resolve Issue</button></td>
                    </tr>
                </table>
                <br>
                <div id="reportDetailsBox" class="report-details-box">
                    <h3 id="reportDetailTitle" class="report-detail-title">Report Investigation Details</h3>
                    <div id="reportDetailContent"></div>
                </div>
            </fieldset>

            <fieldset id="skills" class="tab-content">
                <legend> AI Skill Matching Tag Engine </legend>
                <table>
                    <tr>
                        <td><label for="SkillName">Add Skill Category Tag:</label></td>
                        <td>
                            <input type="text" id="SkillName" name="SkillName" placeholder="Select skill from the list" readonly>
                            <p id="SkillError"></p>
                        </td>
                        <td width="20%"><button type="button" class="btn-action-small" id="toggleSkillBtn">+ Add Skill Tag</button></td>
                    </tr>
                </table>
                <div id="skillCheckboxBox" class="skill-checkbox-box">
                    <label><input type="checkbox" class="skill-checkbox" value="HTML"> HTML</label>
                    <label><input type="checkbox" class="skill-checkbox" value="CSS"> CSS</label>
                    <label><input type="checkbox" class="skill-checkbox" value="JavaScript"> JavaScript</label>
                    <label><input type="checkbox" class="skill-checkbox" value="SQL"> SQL</label>
                    <label><input type="checkbox" class="skill-checkbox" value="Git"> Git</label>
                    <label><input type="checkbox" class="skill-checkbox" value="Python"> Python</label>
                </div>
                <div id="skillResultBox" class="skill-result-box"></div>
            </fieldset>

            <fieldset id="account" class="tab-content">
                <legend> Admin Account Profile & Settings </legend>
                <form id="profileForm" method="POST" action="" autocomplete="off">
                    <input type="hidden" name="old_username" value="<?php echo $admin_profile['username'] ?? ''; ?>">
                    <table>
                        <tr>
                            <td><label for="profileFullName">Full Name:</label></td>
                            <td><input type="text" id="profileFullName" name="profileFullName" value="<?php echo $admin_profile['full_name'] ?? ''; ?>" disabled></td>
                        </tr>
                        <tr>
                            <td><label for="profileEmail">Email Address:</label></td>
                            <td><input type="email" id="profileEmail" name="profileEmail" value="<?php echo $admin_profile['email'] ?? ''; ?>" disabled></td>
                        </tr>
                        <tr>
                            <td><label for="profilePhone">Phone Number:</label></td>
                            <td><input type="text" id="profilePhone" name="profilePhone" value="<?php echo $admin_profile['phone'] ?? ''; ?>" disabled></td>
                        </tr>
                        <tr>
                            <td><label>Gender:</label></td>
                            <td>
                                <input type="radio" id="profileMale" name="profileGender" value="Male" <?php if (strtolower($admin_profile['gender'] ?? '') == 'male') echo 'checked'; ?> disabled>
                                <label for="profileMale">Male</label>
                                <input type="radio" id="profileFemale" name="profileGender" value="Female" <?php if (strtolower($admin_profile['gender'] ?? '') == 'female') echo 'checked'; ?> disabled>
                                <label for="profileFemale">Female</label>
                                <input type="radio" id="profileOther" name="profileGender" value="Other" <?php if (strtolower($admin_profile['gender'] ?? '') == 'other') echo 'checked'; ?> disabled>
                                <label for="profileOther">Other</label>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="profileUsername">Username:</label></td>
                            <td><input type="text" id="profileUsername" name="profileUsername" value="<?php echo $admin_profile['username'] ?? ''; ?>" disabled></td>
                        </tr>
                        <tr>
                            <td><label for="profilePassword">Password:</label></td>
                            <td>
                                <input type="password" id="profilePassword" name="profilePassword" placeholder="New password (leave blank to keep old)" autocomplete="new-password" disabled>
                                <div class="show-pass-box">
                                    <input type="checkbox" id="toggleProfilePass" class="checkbox-no-margin">
                                    <label for="toggleProfilePass">Show Password</label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="profile-btn-box">
                                <button type="button" class="btn-action-small" id="editProfileBtn">Edit Profile</button>
                                <button type="submit" class="btn-action-small btn-save" id="saveProfileBtn" name="update_profile">Save Changes</button>
                            </td>
                        </tr>
                    </table>
                </form>
            </fieldset>
        </div>
    </div>
</body>
</html>