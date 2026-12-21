console.log("Admin Registration & Dashboard JS Loaded");

document.addEventListener("DOMContentLoaded", function () 
{
                let ctx = document.getElementById('growthChart');
    if (ctx && typeof Chart !== "undefined") 
        {
        let totalUserCount = parseInt(document.getElementById('total_user_count').value) || 0;
        let totalJobCount = parseInt(document.getElementById('total_job_count').value) || 0;
        let totalSeekerCount = parseInt(document.getElementById('total_seeker_count').value) || 0;

        new Chart(ctx.getContext('2d'), 
        {
            type: 'bar',
            data: 
            {
                labels: ['Current'],
                datasets: [
                    {
                        label: 'Total Registered Users',
                        data: [totalUserCount],
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                        borderColor: '#3b82f6',
                        borderWidth: 1
                    },
                    {
                        label: 'Active Job Postings',
                        data: [totalJobCount],
                        backgroundColor: 'rgba(16, 185, 129, 0.7)',
                        borderColor: '#10b981',
                        borderWidth: 1
                    },
                    {
                        label: 'Total Job Seeker',
                        data: [totalSeekerCount],
                        backgroundColor: 'rgba(245, 158, 11, 0.7)',
                        borderColor: '#f59e0b',
                        borderWidth: 1
                    }
                ]
            },
            options: 
            {
                responsive: true,
                maintainAspectRatio: false,
                plugins: 
                {
                    legend: 
                    {
                        position: 'top'
                    }
                },
                scales:
                 {
                    x: {
                        title: 
                        {
                            display: true,
                            text: 'Category'
                        }
                    },
                    y: 
                    {
                        beginAtZero: true,
                        grace: '10%',
                        title: 
                        {
                            display: true,
                            text: 'Total Count'
                        },
                        ticks: 
                        {
                            stepSize: 1,
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    const newEmpForm = document.getElementById("newEmployerForm");
    if (newEmpForm) {
        newEmpForm.addEventListener("submit", function (event) {
            if (!validateNewEmployer()) {
                event.preventDefault();
            } else {
                event.preventDefault();
                
                let compName = document.getElementById("newCompName").value.trim();
                let email = document.getElementById("newEmail").value.trim();
                
                let tableBody = document.querySelector("#userTable tbody");
                let newId = "USR-" + Math.floor(103 + Math.random() * 900);

                let newRow = document.createElement("tr");
                newRow.setAttribute("style", "cursor: pointer;");
                newRow.setAttribute("data-role", "Employer");
                newRow.setAttribute("onclick", `showUserDetails('${newId}')`);
                
                newRow.innerHTML = `
                    <td><a href="javascript:void(0)" style="color: #2563eb; font-weight: bold;">${newId}</a></td>
                    <td><strong>${compName}</strong></td>
                    <td>Employer</td>
                    <td>${email}</td>
                    <td><span class="badge-active">Active</span></td>
                    <td><button class="btn-action-small btn-danger" onclick="event.stopPropagation(); alert('User Account Suspended')">Suspend</button></td>
                `;

                tableBody.appendChild(newRow);

                alert("New Employer Account Created Successfully!");
                
                newEmpForm.reset();
                document.getElementById("addUserBox").style.display = "none";
                document.getElementById("NewCompError").innerHTML = "";
                document.getElementById("NewEmailError").innerHTML = "";
                document.getElementById("NewPhoneError").innerHTML = "";
                document.getElementById("NewUserError").innerHTML = "";
                document.getElementById("NewPassError").innerHTML = "";
            }
        });
    }

    const regForm = document.getElementById("adminRegisterForm");
    if (regForm) {
        regForm.addEventListener("submit", function (event) {
            if (!validateAdminRegistration()) {
                event.preventDefault();
            }
            // CHANGE KORA HOISE EKHANE:
            // Age valid holeo preventDefault() diye localStorage e save kore Dashboard.html e pathay dito.
            // Ekhon valid hole ar atkabo na - form ta PHP / RegistrationController.php te jabe, DB te save hobe.
        });
    }

    const skillForm = document.getElementById("skillForm");
    if (skillForm) {
        skillForm.addEventListener("submit", function (event) {
            let skillInput = document.getElementById("SkillName").value.trim();
            let err = document.getElementById("SkillError");
            if (skillInput === "") {
                err.innerHTML = "Please enter a valid skill tag";
                event.preventDefault();
            } else {
                err.innerHTML = "";
                event.preventDefault();
                alert("Skill Tag Added Successfully!");
                document.getElementById("SkillName").value = "";
            }
        });
    }

    let navLinks = document.querySelectorAll(".nav-link[data-section]");
    navLinks.forEach(function (link) {
        link.addEventListener("click", function (event) {
            event.preventDefault();
            showSection(link.getAttribute("data-section"), link);
        });
    });

    const roleFilter = document.getElementById("roleFilter");
    if (roleFilter) {
        roleFilter.addEventListener("change", filterUserTable);
    }

    const jobTypeFilter = document.getElementById("jobTypeFilter");
    if (jobTypeFilter) {
        jobTypeFilter.addEventListener("change", filterJobTable);
    }

        let userRows = document.querySelectorAll(".user-row");
    userRows.forEach(function (row) {
        row.addEventListener("click", function () {
            showUserDetails(row);
        });
    });

    let jobRows = document.querySelectorAll(".job-row");
    jobRows.forEach(function (row) {
        row.addEventListener("click", function () {
            showJobDetails(row.getAttribute("data-job-id"));
        });
    });

    let reportRows = document.querySelectorAll(".report-row");
    reportRows.forEach(function (row) {
        row.addEventListener("click", function () {
            showReportDetails(row.getAttribute("data-report-id"));
        });
    });

    let actionButtons = document.querySelectorAll(".action-btn");
    actionButtons.forEach(function (button) {
        button.addEventListener("click", function (event) {
            event.stopPropagation();
            alert(button.getAttribute("data-action-message"));
        });
    });

    let removeUserButtons = document.querySelectorAll(".remove-user-btn");
    removeUserButtons.forEach(function (button) {
        button.addEventListener("click", function (event) {
            event.stopPropagation();
            let userName = button.getAttribute("data-user-name");
            let confirmRemove = confirm("Are you sure you want to remove " + userName + "? This cannot be undone.");
            if (!confirmRemove) {
                event.preventDefault();
            }
        });
    });

    const toggleLoginPass = document.getElementById("toggleLoginPass");
    if (toggleLoginPass) {
        toggleLoginPass.addEventListener("click", function () {
            togglePasswordVisibility("Password");
        });
    }

    const toggleProfilePass = document.getElementById("toggleProfilePass");
    if (toggleProfilePass) {
        toggleProfilePass.addEventListener("click", function () {
            togglePasswordVisibility("profilePassword");
        });
    }

    const editProfileBtn = document.getElementById("editProfileBtn");
    if (editProfileBtn) {
        editProfileBtn.addEventListener("click", enableProfileEdit);
    }
});

function toggleAddUserForm() {
    let box = document.getElementById("addUserBox");
    if (box) {
        if (box.style.display === "none") {
            box.style.display = "block";
        } else {
            box.style.display = "none";
        }
    }
}

function validateNewEmployer() {
    let isValid = true;

    let compName = document.getElementById("newCompName").value.trim();
    let compErr = document.getElementById("NewCompError");
    if (compName === "") {
        compErr.innerHTML = "Company name is required";
        isValid = false;
    } else {
        compErr.innerHTML = "";
    }

    let email = document.getElementById("newEmail").value.trim();
    let emailErr = document.getElementById("NewEmailError");
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        emailErr.innerHTML = "Email is required";
        isValid = false;
    } else if (!emailRegex.test(email)) {
        emailErr.innerHTML = "Invalid email format";
        isValid = false;
    } else {
        emailErr.innerHTML = "";
    }

    let phone = document.getElementById("newPhone").value.trim();
    let phoneErr = document.getElementById("NewPhoneError");
    if (phone === "") {
        phoneErr.innerHTML = "Phone number is required";
        isValid = false;
    } else {
        phoneErr.innerHTML = "";
    }

    let username = document.getElementById("newUsername").value.trim();
    let userErr = document.getElementById("NewUserError");
    if (username === "") {
        userErr.innerHTML = "Username is required";
        isValid = false;
    } else if (username.length < 4 || username.length > 15) {
        userErr.innerHTML = "Username must be between 4 to 15 characters";
        isValid = false;
    } else {
        userErr.innerHTML = "";
    }

    let password = document.getElementById("newPassword").value;
    let passErr = document.getElementById("NewPassError");
    let passRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    if (password === "") {
        passErr.innerHTML = "Password is required";
        isValid = false;
    } else if (!passRegex.test(password)) {
        passErr.innerHTML = "Must be 8+ chars with uppercase, lowercase & number";
        isValid = false;
    } else {
        passErr.innerHTML = "";
    }

    return isValid;
}

function filterUserTable() {
    let filterValue = document.getElementById("roleFilter").value;
    let tableRows = document.querySelectorAll("#userTable tbody tr");
    let serial = 1;

    tableRows.forEach(function (row) {
        let userRole = row.getAttribute("data-role");
        if (filterValue === "All" || userRole === filterValue) {
            row.style.display = "";
            row.querySelector(".user-id-text").innerHTML = "USR-" + serial;
            serial++;
        } else {
            row.style.display = "none";
        }
    });

    let userDetailsBox = document.getElementById("userDetailsBox");
    if (userDetailsBox) {
        userDetailsBox.style.display = "none";
    }
}

function filterJobTable() {
    let filterValue = document.getElementById("jobTypeFilter").value;
    let tableRows = document.querySelectorAll("#jobTable tbody tr");

    tableRows.forEach(function (row) {
        let jobType = row.getAttribute("data-type");
        if (filterValue === "All" || jobType === filterValue) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });

    let jobDetailsBox = document.getElementById("jobDetailsBox");
    if (jobDetailsBox) {
        jobDetailsBox.style.display = "none";
    }
}

function togglePasswordVisibility(fieldId) {
    let passInput = document.getElementById(fieldId);
    if (passInput) {
        if (passInput.type === "password") {
            passInput.type = "text";
        } else {
            passInput.type = "password";
        }
    }
}

function showSection(sectionId, element) {
    let contents = document.getElementsByClassName("tab-content");
    for (let i = 0; i < contents.length; i++) {
        contents[i].style.display = "none";
    }

    let navLinks = document.getElementsByClassName("nav-link");
    for (let i = 0; i < navLinks.length; i++) {
        navLinks[i].classList.remove("active");
        navLinks[i].style.backgroundColor = "transparent";
    }

    let selectedSection = document.getElementById(sectionId);
    if (selectedSection) {
        selectedSection.style.display = "block";
    }

    if (element) {
        element.classList.add("active");
        element.style.backgroundColor = "#3b82f6";
    }
}

function showUserDetails(row) {
    let box = document.getElementById("userDetailsBox");
    let title = document.getElementById("detailTitle");
    let content = document.getElementById("detailContent");

    if (!box || !content) return;

    box.style.display = "block";

    let role = row.getAttribute("data-role");
    let name = row.getAttribute("data-name");

    title.innerHTML = "User Profile: " + name + " (" + role + ")";

    if (role === "Job Seeker") {
        content.innerHTML = `
            <table>
                <tr>
                    <td width="33%"><strong>Email:</strong> ${row.getAttribute("data-email")}</td>
                    <td width="33%"><strong>Phone:</strong> ${row.getAttribute("data-phone")}</td>
                    <td width="34%"><strong>Location:</strong> ${row.getAttribute("data-location")}</td>
                </tr>
                <tr>
                    <td><strong>Degree:</strong> ${row.getAttribute("data-degree")}</td>
                    <td><strong>Institution:</strong> ${row.getAttribute("data-institution")}</td>
                    <td><strong>Passing Year:</strong> ${row.getAttribute("data-passing-year")}</td>
                </tr>
                <tr>
                    <td><strong>CGPA:</strong> ${row.getAttribute("data-cgpa")}</td>
                    <td><strong>Experience:</strong> ${row.getAttribute("data-experience")}</td>
                    <td><strong>Skills:</strong> ${row.getAttribute("data-skills")}</td>
                </tr>
                <tr>
                    <td colspan="2"><strong>About:</strong> ${row.getAttribute("data-about")}</td>
                    <td><strong>Member Since:</strong> ${row.getAttribute("data-created-at")}</td>
                </tr>
            </table>
        `;
    } else {
        content.innerHTML = `
            <table>
                <tr>
                    <td width="33%"><strong>Email:</strong> ${row.getAttribute("data-email")}</td>
                    <td width="33%"><strong>Phone:</strong> ${row.getAttribute("data-phone")}</td>
                    <td width="34%"><strong>Designation:</strong> ${row.getAttribute("data-designation")}</td>
                </tr>
            </table>
        `;
    }
}

function showJobDetails(jobId) {
    let box = document.getElementById("jobDetailsBox");
    let title = document.getElementById("jobDetailTitle");
    let content = document.getElementById("jobDetailContent");

    if (!box || !content) return;

    box.style.display = "block";

    if (jobId === 'JOB-501') {
        title.innerHTML = "Job Details: C++ OpenGL Graphics Engineer (GameStudio Inc)";
        content.innerHTML = `
            <table>
                <tr>
                    <td width="33%"><strong>Salary Offered:</strong> $80,000 - $110,000 / Year</td>
                    <td width="33%"><strong>Employment Type:</strong> Full-Time Job</td>
                    <td width="34%"><strong>Vacancies:</strong> 2</td>
                </tr>
                <tr>
                    <td><strong>AI Match Weight:</strong> <span style="color: green; font-weight: bold;">95.4% High Fit</span></td>
                    <td><strong>Applicants Count:</strong> 42 Candidates</td>
                    <td><strong>Posting Date:</strong> October 28, 2026</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <strong>Job Description:</strong> Looking for a dedicated C++ and OpenGL graphics engineer to build high-performance rendering pipelines, 2.5D visualizers, and interactive game UI assets.
                    </td>
                </tr>
            </table>
        `;
    } else if (jobId === 'JOB-502') {
        title.innerHTML = "Job Details: Computer Vision & AI Specialist (DataLab Research)";
        content.innerHTML = `
            <table>
                <tr>
                    <td width="33%"><strong>Salary Offered:</strong> $95,000 / Year</td>
                    <td width="33%"><strong>Employment Type:</strong> Full-Time Job</td>
                    <td width="34%"><strong>Vacancies:</strong> 1</td>
                </tr>
                <tr>
                    <td><strong>AI Match Weight:</strong> <span style="color: green; font-weight: bold;">91.8% Fit</span></td>
                    <td><strong>Applicants Count:</strong> 29 Candidates</td>
                    <td><strong>Posting Date:</strong> October 29, 2026</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <strong>Job Description:</strong> Seeking data analysts and AI specialists proficient in Python, Pandas, Matplotlib, Seaborn, and OpenCV for dataset processing and model training.
                    </td>
                </tr>
            </table>
        `;
    } else if (jobId === 'JOB-503') {
        title.innerHTML = "Job Details: Python Data Science Intern (AI Research Lab)";
        content.innerHTML = `
            <table>
                <tr>
                    <td width="33%"><strong>Stipend Offered:</strong> $1,500 / Month</td>
                    <td width="33%"><strong>Employment Type:</strong> Internship</td>
                    <td width="34%"><strong>Vacancies:</strong> 4</td>
                </tr>
                <tr>
                    <td><strong>AI Match Weight:</strong> <span style="color: green; font-weight: bold;">88.5% Fit</span></td>
                    <td><strong>Applicants Count:</strong> 74 Candidates</td>
                    <td><strong>Posting Date:</strong> November 1, 2026</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <strong>Job Description:</strong> Exciting internship opportunity for undergraduate students skilled in Python, Pandas, and data visualization notebooks to assist in training ML classification models.
                    </td>
                </tr>
            </table>
        `;
    } else if (jobId === 'JOB-504') {
        title.innerHTML = "Job Details: Frontend Web Developer (Webify Solutions)";
        content.innerHTML = `
            <table>
                <tr>
                    <td width="33%"><strong>Salary Offered:</strong> $45,000 / Year (Part-Time)</td>
                    <td width="33%"><strong>Employment Type:</strong> Part-Time Job</td>
                    <td width="34%"><strong>Vacancies:</strong> 2</td>
                </tr>
                <tr>
                    <td><strong>AI Match Weight:</strong> <span style="color: green; font-weight: bold;">92.1% Fit</span></td>
                    <td><strong>Applicants Count:</strong> 31 Candidates</td>
                    <td><strong>Posting Date:</strong> November 2, 2026</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <strong>Job Description:</strong> Looking for modular HTML, CSS, and JavaScript developers to build responsive SaaS admin portal dashboards and dynamic user interfaces.
                    </td>
                </tr>
            </table>
        `;
    } else if (jobId === 'JOB-505') {
        title.innerHTML = "Job Details: Game UI/UX Design Intern (PixelCraft Studios)";
        content.innerHTML = `
            <table>
                <tr>
                    <td width="33%"><strong>Stipend Offered:</strong> $1,200 / Month</td>
                    <td width="33%"><strong>Employment Type:</strong> Internship</td>
                    <td width="34%"><strong>Vacancies:</strong> 3</td>
                </tr>
                <tr>
                    <td><strong>AI Match Weight:</strong> <span style="color: green; font-weight: bold;">94.0% Fit</span></td>
                    <td><strong>Applicants Count:</strong> 55 Candidates</td>
                    <td><strong>Posting Date:</strong> November 3, 2026</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <strong>Job Description:</strong> Seeking creative designers to craft 【entity-Free Fire¦canonical_name=Free Fire】 style battle royale avatars, 4K thumbnails, YouTube logos, and vertical Shorts visual assets.
                    </td>
                </tr>
            </table>
        `;
    }
}

function showReportDetails(reportId) {
    let box = document.getElementById("reportDetailsBox");
    let title = document.getElementById("reportDetailTitle");
    let content = document.getElementById("reportDetailContent");

    if (!box || !content) return;

    box.style.display = "block";

    if (reportId === 'REP-001') {
        title.innerHTML = "Report Investigation: REP-001 (Job Post #JOB-502)";
        content.innerHTML = `
            <table>
                <tr>
                    <td width="33%"><strong>Reporter Name:</strong> Shaharia Rahman Tanim (USR-101)</td>
                    <td width="33%"><strong>Flagged Date:</strong> November 2, 2026</td>
                    <td width="34%"><strong>AI Risk Flag:</strong> <span style="color: #ef4444; font-weight: bold;">Medium Risk</span></td>
                </tr>
                <tr>
                    <td><strong>Target Entity:</strong> DataLab Research (#JOB-502)</td>
                    <td><strong>Current Status:</strong> Pending Admin Review</td>
                    <td><strong>Assigned Moderator:</strong> Super Admin</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <strong>Incident Description:</strong> The user reported that the job posting lists mismatched AI and computer vision requirements compared to the actual interview screening rounds. Investigation required.
                    </td>
                </tr>
            </table>
        `;
    }
}

function enableProfileEdit() {
    document.getElementById("profileFullName").disabled = false;
    document.getElementById("profileEmail").disabled = false;
    document.getElementById("profilePhone").disabled = false;
    document.getElementById("profileMale").disabled = false;
    document.getElementById("profileFemale").disabled = false;
    document.getElementById("profileOther").disabled = false;
    document.getElementById("profileUsername").disabled = false;
    document.getElementById("profilePassword").disabled = false;

    document.getElementById("editProfileBtn").style.display = "none";
    document.getElementById("saveProfileBtn").style.display = "inline-block";
}

function validateAdminRegistration() {
    let isValid = true;

    let fullName = document.getElementById("FullName").value.trim();
    let nameErr = document.getElementById("NameError");
    if (fullName === "") {
        nameErr.innerHTML = "Full Name is required";
        isValid = false;
    } else if (fullName.length < 3) {
        nameErr.innerHTML = "Name must be at least 3 characters";
        isValid = false;
    } else {
        nameErr.innerHTML = "";
    }

    let email = document.getElementById("AdminEmail").value.trim();
    let emailErr = document.getElementById("EmailError");
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        emailErr.innerHTML = "Email is required";
        isValid = false;
    } else if (!emailRegex.test(email)) {
        emailErr.innerHTML = "Invalid email format";
        isValid = false;
    } else {
        emailErr.innerHTML = "";
    }

    let phone = document.getElementById("Phone").value.trim();
    let phoneErr = document.getElementById("PhoneError");
    if (phone === "") {
        phoneErr.innerHTML = "Phone number is required";
        isValid = false;
    } else {
        phoneErr.innerHTML = "";
    }

    let genders = document.querySelectorAll('input[name="gender"]');
    let genderErr = document.getElementById("GenderError");
    let genderSelected = false;
    for (let i = 0; i < genders.length; i++) {
        if (genders[i].checked) {
            genderSelected = true;
            break;
        }
    }
    if (!genderSelected) {
        genderErr.innerHTML = "Please select gender";
        isValid = false;
    } else {
        genderErr.innerHTML = "";
    }

    let username = document.getElementById("Username").value.trim();
    let userErr = document.getElementById("UserError");
    if (username === "") {
        userErr.innerHTML = "Username is required";
        isValid = false;
    } else if (username.length < 4 || username.length > 15) {
        userErr.innerHTML = "Username must be between 4 to 15 characters";
        isValid = false;
    } else {
        userErr.innerHTML = "";
    }

    let password = document.getElementById("Password").value;
    let passErr = document.getElementById("PassError");
    let passRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    if (password === "") {
        passErr.innerHTML = "Password is required";
        isValid = false;
    } else if (!passRegex.test(password)) {
        passErr.innerHTML = "Must be 8+ chars with uppercase, lowercase & number";
        isValid = false;
    } else {
        passErr.innerHTML = "";
    }

    let confirmPass = document.getElementById("ConfirmPassword").value;
    let confirmErr = document.getElementById("ConfirmPassError");
    if (confirmPass === "") {
        confirmErr.innerHTML = "Please confirm your password";
        isValid = false;
    } else if (confirmPass !== password) {
        confirmErr.innerHTML = "Passwords do not match";
        isValid = false;
    } else {
        confirmErr.innerHTML = "";
    }

    return isValid;
}