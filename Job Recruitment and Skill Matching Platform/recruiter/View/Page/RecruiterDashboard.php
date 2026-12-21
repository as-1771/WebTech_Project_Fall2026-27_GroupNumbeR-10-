<?php
include "../../Controller/RecruiterDashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recruiter AI Dashboard</title>
    <link rel="stylesheet" href="../Design/Job-Reqruiter.css">
    </head>
<body>
<input type="hidden" id="serverJobMessage" value="<?php echo htmlspecialchars($jobMessage); ?>">
<input type="hidden" id="serverProfileName" value="<?php echo htmlspecialchars($profileData["fullName"] ?? ""); ?>">
<input type="hidden" id="serverProfileEmail" value="<?php echo htmlspecialchars($profileData["email"] ?? ""); ?>">
<input type="hidden" id="serverProfilePhone" value="<?php echo htmlspecialchars($profileData["phone"] ?? ""); ?>">
<input type="hidden" id="serverProfileDesignation" value="<?php echo htmlspecialchars($profileData["designation"] ?? ""); ?>">
<input type="hidden" id="serverProfileUsername" value="<?php echo htmlspecialchars($profileData["username"] ?? ""); ?>">
<?php foreach($serverJobs as $job) { ?>
<div class="server-job" style="display:none;" data-id="<?php echo (int)$job["id"]; ?>" data-title="<?php echo htmlspecialchars($job["title"]); ?>" data-location="<?php echo htmlspecialchars($job["location"]); ?>" data-salary="<?php echo htmlspecialchars($job["salary"]); ?>" data-vacancy="<?php echo htmlspecialchars($job["vacancy"]); ?>" data-experience="<?php echo htmlspecialchars($job["experience"]); ?>" data-job-type="<?php echo htmlspecialchars($job["jobType"]); ?>" data-deadline="<?php echo htmlspecialchars($job["deadline"]); ?>" data-skills="<?php echo htmlspecialchars($job["skills"]); ?>" data-description="<?php echo htmlspecialchars($job["description"]); ?>"></div>
<?php } ?>




<div class="dashboard-card">

    <div class="top-header">
        <div class="header-title">
            <h2>Recruiter AI Dashboard</h2>
            <p>Role: Senior Developer Positions &nbsp;|&nbsp; Logged in as: <strong><?php echo htmlspecialchars($loggedInUser); ?></strong> &nbsp; <a href="Logout.php" class="logout-link">Logout</a></p>
        </div>
        <div class="nav-toggle">
            <button class="tab-btn active" data-tab="applicants">Applicants</button>
            <button class="tab-btn" data-tab="ai">AI Assistant</button>
            <button class="tab-btn" data-tab="jobPost">Job Post</button>
            <button class="tab-btn" data-tab="profile">Profile</button>
        </div>
    </div>

    <div id="tab-applicants" class="tab-content active">

        <div class="filter-bar">
            <div class="filter-pills">
                <button class="filter-pill active" data-filter="All">All</button>
                <button class="filter-pill" data-filter="Shortlisted">Shortlisted</button>
                <button class="filter-pill" data-filter="Pending">Pending</button>
                <button class="filter-pill" data-filter="Rejected">Rejected</button>
            </div>

            <select id="sortSelect" class="sort-select">
                <option value="highToLow">Highest Match &#9662;</option>
                <option value="lowToHigh">Lowest Match &#9662;</option>
            </select>
        </div>

        <div class="candidate-list" id="candidateList"></div>

        <div class="detail-panel" id="detailPanel"></div>

        <div class="chart-card">
            <div class="chart-title">Candidate Match Scores</div>
            <div class="chart-grid">
                <div class="y-axis">
                    <span>100</span>
                    <span>50</span>
                    <span>0</span>
                </div>
                <div class="chart-body">
                    <div class="chart-bars" id="chartBars"></div>
                    <div class="x-axis" id="xAxis"></div>
                </div>
            </div>
        </div>

    </div>

    <div id="tab-ai" class="tab-content">
        <div class="ai-card">
            <h3>AI Job Description Optimizer</h3>
            <p class="subtitle">Generate automated skill criteria or adjust candidate weighting thresholds.</p>

            <form id="aiCriteriaForm">
                <div class="form-group">
                    <label for="positionTitle">Position Title</label>
                    <input type="text" id="positionTitle" class="form-input" value="Senior React / Node.js Lead">
                </div>

                <div class="form-group">
                    <label for="requiredSkills">Required Skills (Comma Separated)</label>
                    <textarea id="requiredSkills" class="form-textarea">React, Node.js, Express, MongoDB, Docker, AWS</textarea>
                </div>

                <button type="submit" class="btn-submit">Apply Criteria & Recalculate</button>
            </form>
        </div>
    </div>

    <div id="tab-jobPost" class="tab-content">
        <div class="job-post-card">
            <h3>Create & Manage Job Vacancies</h3>
            <p class="subtitle">Post new job openings, specify skill requirements, locations, salary, and active vacancies.</p>

            <form id="jobPostForm" method="post" action="" novalidate>
                <input type="hidden" id="jobIdInput" name="jobId" value="0">
                <p style="text-align:center; color:#15803d; font-weight:600;"><?php echo $jobMessage; ?></p>
                <div class="form-group">
                    <label for="jobTitleInput">Job Title</label>
                    <input type="text" id="jobTitleInput" name="jobTitle" class="form-input" placeholder="e.g. Full Stack Engineer">
                    <div id="jobTitleError" class="error-text"></div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jobLocationInput">Location</label>
                        <input type="text" id="jobLocationInput" name="jobLocation" class="form-input" placeholder="e.g. Remote / Dhaka">
                        <div id="jobLocationError" class="error-text"></div>
                    </div>
                    <div class="form-group">
                        <label for="jobSalaryInput">Salary Range</label>
                        <input type="text" id="jobSalaryInput" name="jobSalary" class="form-input" placeholder="e.g. $1,000 - $1,500">
                        <div id="jobSalaryError" class="error-text"></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jobVacancyInput">Vacancy Count</label>
                        <input type="number" id="jobVacancyInput" name="jobVacancy" class="form-input" placeholder="e.g. 2" min="1">
                        <div id="jobVacancyError" class="error-text"></div>
                    </div>
                    <div class="form-group">
                        <label for="jobExperienceInput">Experience Required</label>
                        <input type="text" id="jobExperienceInput" name="jobExperience" class="form-input" placeholder="e.g. 2 Years or N/A">
                        <div id="jobExperienceError" class="error-text"></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jobTypeInput">Job Type</label>
                        <select id="jobTypeInput" name="jobType" class="form-select">
                            <option value="">Select Job Type</option>
                            <option value="Internship">Internship</option>
                            <option value="Full-Time Job">Full-Time Job</option>
                            <option value="Part-Time Job">Part-Time Job</option>
                        </select>
                        <div id="jobTypeError" class="error-text"></div>
                    </div>
                    <div class="form-group">
                        <label for="jobDeadlineInput">Deadline (Calendar)</label>
                        <input type="date" id="jobDeadlineInput" name="jobDeadline" class="form-input">
                        <div id="jobDeadlineError" class="error-text"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="jobSkillsInput">Required Skills (Comma Separated)</label>
                    <input type="text" id="jobSkillsInput" name="jobSkills" class="form-input" placeholder="e.g. React, Node.js, Docker">
                    <div id="jobSkillsError" class="error-text"></div>
                </div>

                <div class="form-group">
                    <label for="jobDescInput">Job Description / Info</label>
                    <textarea id="jobDescInput" name="jobDescription" class="form-textarea" placeholder="Enter job summary and requirements to show customers..."></textarea>
                    <div id="jobDescError" class="error-text"></div>
                </div>

                <button type="submit" name="postJob" id="jobSubmitBtn" class="btn-submit">Post Job Vacancy</button>
            </form>
        </div>

        <div class="job-post-card">
            <h3>Active Job Postings</h3>
            <p class="subtitle">Manage, edit, or delete your posted job vacancies.</p>
            <div id="postedJobsList"></div>
        </div>
    </div>

    <form id="deleteJobForm" method="post" action="" style="display:none;"><input type="hidden" id="deleteJobInput" name="deleteJob" value=""></form>
        <div id="tab-profile" class="tab-content">
        <div class="job-post-card">
            <h3>Recruiter Profile</h3>
            <p class="subtitle">View and update your registered account information. Click Edit under any field to modify and save.</p>
            <div id="profileFieldsContainer"></div>
        </div>
    </div>

</div>




<script src="../Job-Reqruiter.js"></script>
</body>
</html>