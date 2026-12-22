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
                labels: [''],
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
                        ticks:
                        {
                            display: false
                        },
                        grid:
                        {
                            display: false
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
        });
    }

    const toggleSkillBtn = document.getElementById("toggleSkillBtn");
    if (toggleSkillBtn) {
        toggleSkillBtn.addEventListener("click", function () {
            let box = document.getElementById("skillCheckboxBox");
            if (box.style.display === "block") {
                box.style.display = "none";
            } else {
                box.style.display = "block";
            }
        });
    }

    let skillCheckboxes = document.querySelectorAll(".skill-checkbox");
    skillCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener("change", searchSeekersBySkill);
    });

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
            showJobDetails(row);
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

    let removeJobButtons = document.querySelectorAll(".remove-job-btn");
    removeJobButtons.forEach(function (button) {
        button.addEventListener("click", function (event) {
            event.stopPropagation();
            let jobTitle = button.getAttribute("data-job-title");
            let confirmRemove = confirm("Are you sure you want to remove the job: " + jobTitle + "? This cannot be undone.");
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

function searchSeekersBySkill() {
    let selectedSkills = [];
    let skillCheckboxes = document.querySelectorAll(".skill-checkbox");

    skillCheckboxes.forEach(function (checkbox) {
        if (checkbox.checked) {
            selectedSkills.push(checkbox.value);
        }
    });

    document.getElementById("SkillName").value = selectedSkills.join(", ");

    let resultBox = document.getElementById("skillResultBox");

    if (selectedSkills.length === 0) {
        resultBox.innerHTML = "";
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "../../Controller/SkillSearchController.php?skills=" + encodeURIComponent(selectedSkills.join(",")), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            let seekers = JSON.parse(xhr.responseText);
            resultBox.innerHTML = "";

            if (seekers.length === 0) {
                let message = document.createElement("p");
                message.className = "skill-no-result";
                message.textContent = "No job seeker found with the selected skills.";
                resultBox.appendChild(message);
                return;
            }

            let table = document.createElement("table");
            table.className = "data-table";

            let headerRow = document.createElement("tr");
            let headers = ["Name", "Email", "Skills", "Match"];
            headers.forEach(function (headerText) {
                let th = document.createElement("th");
                th.textContent = headerText;
                headerRow.appendChild(th);
            });
            table.appendChild(headerRow);

            seekers.forEach(function (seeker) {
                let row = document.createElement("tr");

                let nameCell = document.createElement("td");
                let nameStrong = document.createElement("strong");
                nameStrong.textContent = seeker.name;
                nameCell.appendChild(nameStrong);
                row.appendChild(nameCell);

                let emailCell = document.createElement("td");
                emailCell.textContent = seeker.email;
                row.appendChild(emailCell);

                let skillsCell = document.createElement("td");
                skillsCell.textContent = seeker.skills;
                row.appendChild(skillsCell);

                let matchCell = document.createElement("td");
                let badge = document.createElement("span");
                badge.textContent = seeker.match_type;
                if (seeker.match_type === "Full Match") {
                    badge.className = "badge-active";
                } else {
                    badge.className = "badge-pending";
                }
                matchCell.appendChild(badge);
                row.appendChild(matchCell);

                table.appendChild(row);
            });

            resultBox.appendChild(table);
        }
    };
    xhr.send();
}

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
    let serial = 1;

    tableRows.forEach(function (row) {
        let jobType = row.getAttribute("data-type");
        if (filterValue === "All" || jobType === filterValue) {
            row.style.display = "";
            row.querySelector(".job-id-text").innerHTML = "JOB-" + serial;
            serial++;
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

function showJobDetails(row) {
    let box = document.getElementById("jobDetailsBox");
    let title = document.getElementById("jobDetailTitle");
    let content = document.getElementById("jobDetailContent");

    if (!box || !content) return;

    box.style.display = "block";

    title.innerHTML = "Job Details: " + row.getAttribute("data-title") + " (" + row.getAttribute("data-username") + ")";

    content.innerHTML = `
        <table>
            <tr>
                <td width="33%"><strong>Posted By:</strong> ${row.getAttribute("data-username")}</td>
                <td width="33%"><strong>Location:</strong> ${row.getAttribute("data-location")}</td>
                <td width="34%"><strong>Salary:</strong> ${row.getAttribute("data-salary")}</td>
            </tr>
            <tr>
                <td><strong>Job Type:</strong> ${row.getAttribute("data-type")}</td>
                <td><strong>Vacancy:</strong> ${row.getAttribute("data-vacancy")}</td>
                <td><strong>Experience:</strong> ${row.getAttribute("data-experience")}</td>
            </tr>
            <tr>
                <td><strong>Deadline:</strong> ${row.getAttribute("data-deadline")}</td>
                <td colspan="2"><strong>Skills:</strong> ${row.getAttribute("data-skills")}</td>
            </tr>
            <tr>
                <td colspan="3"><strong>Job Description:</strong> ${row.getAttribute("data-description")}</td>
            </tr>
        </table>
    `;
}

function showReportDetails(reportId) {
    let box = document.getElementById("reportDetailsBox");
    let title = document.getElementById("reportDetailTitle");
    let content = document.getElementById("reportDetailContent");

    if (!box || !content) return;

    box.style.display = "block";

    if (reportId === 'REP-1') {
        title.innerHTML = "Report Investigation: REP-1 (Job Post #JOB-502)";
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