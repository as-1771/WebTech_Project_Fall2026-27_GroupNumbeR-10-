// ---------- ALL PAGES: login check, name, logout ----------

function showPassword()
{
    var pass = document.getElementById("Password");
    var confirm = document.getElementById("ConfirmPassword");

    if(pass.type == "password")
    {
        pass.type = "text";
        confirm.type = "text";
    }
    else
    {
        pass.type = "password";
        confirm.type = "password";
    }
}

if(document.getElementById("Degree"))
{
  document.getElementById("Degree").addEventListener("change",function(){
    if(this.value=="Other"){
      document.getElementById("Otherdeg").classList.remove("hidden");
    }
    else{
      document.getElementById("Otherdeg").classList.add("hidden");
    }
  });
}

if(document.getElementById("Skills"))
{
  document.getElementById("Skills").addEventListener("change",function(){
    if(this.checked)
    {
      document.getElementById("OtherSkills").classList.remove("hidden");
    }
    else{
      document.getElementById("OtherSkills").classList.add("hidden");
    }
  });
}

function collect_data()
{
  let validFirstName = validateFirstName();
  let validLastName = validateLastName();
  let validEmail = validateEmail();
  let validPhone = validatePhone();
  let validLocation = validateLocation();
  let validAbout = validateAbout();
  let validDegree = validateDegree();
  let validInstitution = validateInstitution();
  let validPassingYear = validatePassingYear();
  let validCGPA = validateCGPA();
  let validExperience = validateExperience();
  let validSkills = validateSkills();
  let validUsername = validateUsername();
  let validPassword = validatePassword();
  let validConfirmPassword = validateConfirmPassword();

  return validFirstName && validLastName && validEmail && validPhone && validLocation &&
         validAbout && validDegree && validInstitution && validPassingYear && validCGPA &&
         validExperience && validSkills && validUsername && validPassword && validConfirmPassword;
}


function checkProfile()
{
  let validFirstName = validateFirstName();
  let validLastName = validateLastName();
  let validEmail = validateEmail();
  let validPhone = validatePhone();
  let validLocation = validateLocation();
  let validAbout = validateAbout();
  let validDegree = validateDegree();
  let validInstitution = validateInstitution();
  let validPassingYear = validatePassingYear();
  let validCGPA = validateCGPA();
  let validExperience = validateExperience();

  return validFirstName && validLastName && validEmail && validPhone && validLocation &&
         validAbout && validDegree && validInstitution && validPassingYear && validCGPA &&
         validExperience;
}


function validateFirstName()
{
  let FirstName=document.getElementById("FirstName").value.trim();
  let Error=document.getElementById("FirstNameError");
  if(FirstName=="")
  {
    Error.innerHTML="Enter your First Name";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateLastName()
{
  let LastName=document.getElementById("LastName").value.trim();
  let Error=document.getElementById("LastNameError");
  if(LastName=="")
  {
    Error.innerHTML="Enter your Last Name";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateEmail()
{
  let Email=document.getElementById("Email").value.trim();
  let Error=document.getElementById("EmailError");
  if(Email=="")
  {
    Error.innerHTML="Please Enter the Email";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validatePhone()
{
  let Phone=document.getElementById("Phone").value.trim();
  let Error=document.getElementById("PhoneError");
  if(Phone=="")
  {
    Error.innerHTML="Please Enter Phone Number";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateLocation()
{
  let Location=document.getElementById("Location").value.trim();
  let Error=document.getElementById("LocationError");
  if(Location=="")
  {
    Error.innerHTML="Please Select Location";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateAbout()
{
  let About=document.getElementById("About").value.trim();
  let Error=document.getElementById("AboutError");
  if(About=="")
  {
    Error.innerHTML="Please Write About Yourself";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateDegree()
{
  let Degree=document.getElementById("Degree").value;
  let Otherdeg=document.getElementById("Otherdeg").value.trim();
  let Error=document.getElementById("DegreeError");
  if(Degree=="")
  {
    Error.innerHTML="Please Select Degree";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else if(Degree=="Other" && Otherdeg=="")
  {
    Error.innerHTML="Please Enter Your Degree";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateInstitution()
{
  let Institution=document.getElementById("Institution").value.trim();
  let Error=document.getElementById("InstitutionError");
  if(Institution=="")
  {
    Error.innerHTML="Please Enter your Institution";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validatePassingYear()
{
  let PassingYear=document.getElementById("PassingYear").value.trim();
  let Error=document.getElementById("PassingYearError");
  if(PassingYear=="")
  {
    Error.innerHTML="Enter your Passing Year";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateCGPA()
{
  let CGPA=document.getElementById("CGPA").value.trim();
  let Error=document.getElementById("CGPAError");
  if(CGPA=="")
  {
    Error.innerHTML="Enter your CGPA";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateExperience()
{
  let Experience=document.getElementById("Experience").value.trim();
  let Error=document.getElementById("ExperienceError");
  if(Experience=="")
  {
    Error.innerHTML="Please Select your Experience";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateSkills()
{
  let skills=document.querySelectorAll('input[name="skill[]"]');
  let OtherSkills=document.getElementById("OtherSkills").value.trim();
  let Error=document.getElementById("SkillError");
  let selectedSkills=[];
  for(let i=0; i<skills.length; i++)
  {
    if(skills[i].checked)
    {
      selectedSkills.push(skills[i].value);
    }
  }
  if(selectedSkills.length === 0)
  {
    Error.innerHTML="Please select at least one skill";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else if(selectedSkills.includes("Others") && OtherSkills=="")
  {
    Error.innerHTML="Please Enter Your Skill";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else
  {
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateUsername()
{
  let Username=document.getElementById("Username").value.trim();
  let Error=document.getElementById("UsernameError");
  if(Username=="")
  {
    Error.innerHTML="Enter Username";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validatePassword()
{
  let Password=document.getElementById("Password").value.trim();
  let Error=document.getElementById("PasswordError");
  if(Password=="")
  {
    Error.innerHTML="Enter Your Password";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}

function validateConfirmPassword()
{
  let ConfirmPassword=document.getElementById("ConfirmPassword").value.trim();
  let Error=document.getElementById("ConfirmPasswordError");
  if(ConfirmPassword=="")
  {
    Error.innerHTML="Confirm your password";
    Error.classList.add("error");
    Error.classList.remove("success");
    return false;
  }
  else{
    Error.innerHTML="";
    Error.classList.add("success");
    Error.classList.remove("error");
    return true;
  }
}


function checkLogin()
{
  let validUsername = validateUsername();
  let validPassword = validatePassword();

  return validUsername && validPassword;
}

// function validateFirstName()
// {
//     let FirstName = document.getElementById("FirstName").value.trim();
//     let Error = document.getElementById("FirstNameError");

//     if(FirstName == "")
//     {
//         Error.innerHTML = "Enter Your First Name";
//         Error.style.color = "red";
//         return false;
//     }
//     else if(FirstName.length < 2)
//     {
//         Error.innerHTML = "First Name must be at least 2 Char";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "First Name: " + FirstName;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validateLastName()
// {
//     let LastName = document.getElementById("LastName").value.trim();
//     let Error = document.getElementById("LastNameError");

//     if(LastName == "")
//     {
//         Error.innerHTML = "Enter Your Last Name";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Last Name: " + LastName;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validateEmail()
// {
//     let Email = document.getElementById("Email").value.trim();
//     let Error = document.getElementById("EmailError");
//     let regexpression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

//     if(Email == "")
//     {
//         Error.innerHTML = "Please Enter The Email";
//         Error.style.color = "red";
//         return false;
//     }
//     else if(!regexpression.test(Email))
//     {
//         Error.innerHTML = "Please Enter The Right Email Format";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Email: " + Email;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validatePhone()
// {
//     let Phone = document.getElementById("Phone").value.trim();
//     let Error = document.getElementById("PhoneError");

//     if(Phone == "")
//     {
//         Error.innerHTML = "Please Enter The Phone Number";
//         Error.style.color = "red";
//         return false;
//     }
//     else if(Phone.length != 11 || isNaN(Phone))
//     {
//         Error.innerHTML = "Phone Number must be 11 digits";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Phone: " + Phone;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validateLocation()
// {
//     let Location = document.getElementById("Location").value;
//     let Error = document.getElementById("LocationError");

//     if(Location == "")
//     {
//         Error.innerHTML = "Please Select a Location";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Location: " + Location;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validateDegree()
// {
//     let Degree = document.getElementById("Degree").value;
//     let Error = document.getElementById("DegreeError");

//     if(Degree == "")
//     {
//         Error.innerHTML = "Please Select Your Degree";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Degree: " + Degree;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validateInstitution()
// {
//     let Institution = document.getElementById("Institution").value.trim();
//     let Error = document.getElementById("InstitutionError");

//     if(Institution == "")
//     {
//         Error.innerHTML = "Please Enter Your Institution";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Institution: " + Institution;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validatePassingYear()
// {
//     let Year = Number(document.getElementById("PassingYear").value);
//     let Error = document.getElementById("PassingYearError");

//     if(document.getElementById("PassingYear").value === "")
//     {
//         Error.innerHTML = "Please Enter The Passing Year";
//         Error.style.color = "red";
//         return false;
//     }
//     else if(Year < 2000 || Year > 2030)
//     {
//         Error.innerHTML = "Year Must be between 2000 and 2030";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Passing Year: " + Year;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validateCGPA()
// {
//     let CGPA = Number(document.getElementById("CGPA").value);
//     let Error = document.getElementById("CGPAError");

//     if(document.getElementById("CGPA").value === "")
//     {
//         Error.innerHTML = "Please Enter Your CGPA";
//         Error.style.color = "red";
//         return false;
//     }
//     else if(CGPA < 0 || CGPA > 4)
//     {
//         Error.innerHTML = "CGPA Must be between 0 and 4";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "CGPA: " + CGPA;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validateSkills()
// {
//     let skills = document.querySelectorAll('input[name="skill"]');
//     let Error = document.getElementById("SkillError");
//     let selectedSkills = [];

//     for(let i = 0; i < skills.length; i++)
//     {
//         if(skills[i].checked)
//         {
//             selectedSkills.push(skills[i].value);
//         }
//     }

//     if(selectedSkills.length === 0)
//     {
//         Error.innerHTML = "Please select at least one skill";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Selected Skill(s): " + selectedSkills.join(", ");
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validateUsername()
// {
//     let Username = document.getElementById("Username").value.trim();
//     let Error = document.getElementById("UsernameError");

//     if(Username == "")
//     {
//         Error.innerHTML = "Please Enter a Username";
//         Error.style.color = "red";
//         return false;
//     }
//     else if(Username.length < 4)
//     {
//         Error.innerHTML = "Username must be at least 4 Char";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Username: " + Username;
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validatePassword()
// {
//     let Password = document.getElementById("Password").value;
//     let Error = document.getElementById("PasswordError");

//     if(Password == "")
//     {
//         Error.innerHTML = "Please Enter a Password";
//         Error.style.color = "red";
//         return false;
//     }
//     else if(Password.length < 6)
//     {
//         Error.innerHTML = "Password must be at least 6 Char";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Password OK";
//         Error.style.color = "green";
//         return true;
//     }
// }


// function validateConfirmPassword()
// {
//     let Password = document.getElementById("Password").value;
//     let ConfirmPassword = document.getElementById("ConfirmPassword").value;
//     let Error = document.getElementById("ConfirmPasswordError");

//     if(ConfirmPassword == "")
//     {
//         Error.innerHTML = "Please Confirm The Password";
//         Error.style.color = "red";
//         return false;
//     }
//     else if(ConfirmPassword != Password)
//     {
//         Error.innerHTML = "Passwords do not match";
//         Error.style.color = "red";
//         return false;
//     }
//     else
//     {
//         Error.innerHTML = "Passwords match";
//         Error.style.color = "green";
//         return true;
//     }
// }


// function saveSeeker()
// {
//     let skills = document.querySelectorAll('input[name="skill"]');
//     let selectedSkills = [];

//     for(let i = 0; i < skills.length; i++)
//     {
//         if(skills[i].checked)
//         {
//             selectedSkills.push(skills[i].value);
//         }
//     }

//     localStorage.setItem("seekerUsername", document.getElementById("Username").value.trim());
//     localStorage.setItem("seekerPassword", document.getElementById("Password").value);

//     localStorage.setItem("seekerFirstName", document.getElementById("FirstName").value.trim());
//     localStorage.setItem("seekerLastName", document.getElementById("LastName").value.trim());
//     localStorage.setItem("seekerEmail", document.getElementById("Email").value.trim());
//     localStorage.setItem("seekerPhone", document.getElementById("Phone").value.trim());
//     localStorage.setItem("seekerLocation", document.getElementById("Location").value);
//     localStorage.setItem("seekerAbout", document.getElementById("About").value.trim());

//     localStorage.setItem("seekerDegree", document.getElementById("Degree").value);
//     localStorage.setItem("seekerInstitution", document.getElementById("Institution").value.trim());
//     localStorage.setItem("seekerPassingYear", document.getElementById("PassingYear").value);
//     localStorage.setItem("seekerCGPA", document.getElementById("CGPA").value);
//     localStorage.setItem("seekerExperience", document.getElementById("Experience").value);
//     localStorage.setItem("seekerSkills", selectedSkills.join(","));
// }
function loadSeekerPage() {
  if (localStorage.getItem("loggedInRole") != "Job Seeker") {
    alert("Please login first");
    localStorage.setItem("selectedRole", "Job Seeker");
    window.location.href = "../login.html";
    return;
  }

  let firstName = localStorage.getItem("seekerFirstName");
  let lastName = localStorage.getItem("seekerLastName");
  let fullName = firstName + " " + lastName;
  let initials = firstName.charAt(0) + lastName.charAt(0);

  document.getElementById("userName").innerText = fullName;
  document.getElementById("userAvatar").innerText = initials.toUpperCase();

  if (document.getElementById("welcomeText") != null) {
    document.getElementById("welcomeText").innerText = "Welcome back, " + firstName;
    document.getElementById("todayDate").innerText = new Date().toDateString();
  }

  if (document.getElementById("profileName") != null) {
    loadProfile(fullName, initials);
  }
}

function logout() {
  localStorage.removeItem("loggedInRole");
  alert("You have logged out");
  window.location.href = "../index.html";
}


// ---------- PROFILE PAGE ----------

function removeSkill(button) {
  button.parentElement.remove();
}

function addSkill() {
  let input = document.getElementById("skillInput");
  let name = input.value.trim();

  if (name === "") {
    return;
  }

  let skill = document.createElement("span");
  skill.className = "skill";
  skill.innerHTML = name + ' <button type="button" onclick="removeSkill(this)">×</button>';

  document.getElementById("skillList").appendChild(skill);
  input.value = "";
}

function loadProfile(fullName, initials) {
  document.getElementById("profileName").innerText = fullName;
  document.getElementById("profileAvatar").innerText = initials.toUpperCase();
  document.getElementById("profileInfo").innerText =
    localStorage.getItem("seekerDegree") + " · " + localStorage.getItem("seekerLocation");

  document.getElementById("fname").value = localStorage.getItem("seekerFirstName");
  document.getElementById("lname").value = localStorage.getItem("seekerLastName");
  document.getElementById("email").value = localStorage.getItem("seekerEmail");
  document.getElementById("phone").value = localStorage.getItem("seekerPhone");
  document.getElementById("location").value = localStorage.getItem("seekerLocation");
  document.getElementById("about").value = localStorage.getItem("seekerAbout");

  document.getElementById("degree").value = localStorage.getItem("seekerDegree");
  document.getElementById("university").value = localStorage.getItem("seekerInstitution");
  document.getElementById("year").value = localStorage.getItem("seekerPassingYear");
  document.getElementById("cgpa").value = localStorage.getItem("seekerCGPA");
  document.getElementById("experience").value = localStorage.getItem("seekerExperience");

  let skills = localStorage.getItem("seekerSkills");
  if (skills != null && skills != "") {
    let list = skills.split(",");
    let html = "";
    for (let i = 0; i < list.length; i++) {
      html += '<span class="skill">' + list[i] + ' <button type="button" onclick="removeSkill(this)">×</button></span>';
    }
    document.getElementById("skillList").innerHTML = html;
  }
}

function saveProfile(event) {
  event.preventDefault();

  let firstName = document.getElementById("fname").value.trim();
  let lastName = document.getElementById("lname").value.trim();

  if (firstName == "" || lastName == "") {
    alert("Please enter your first and last name");
    return;
  }

  localStorage.setItem("seekerFirstName", firstName);
  localStorage.setItem("seekerLastName", lastName);
  localStorage.setItem("seekerEmail", document.getElementById("email").value.trim());
  localStorage.setItem("seekerPhone", document.getElementById("phone").value.trim());
  localStorage.setItem("seekerLocation", document.getElementById("location").value);
  localStorage.setItem("seekerAbout", document.getElementById("about").value.trim());

  localStorage.setItem("seekerDegree", document.getElementById("degree").value);
  localStorage.setItem("seekerInstitution", document.getElementById("university").value.trim());
  localStorage.setItem("seekerPassingYear", document.getElementById("year").value);
  localStorage.setItem("seekerCGPA", document.getElementById("cgpa").value);
  localStorage.setItem("seekerExperience", document.getElementById("experience").value);

  let tags = document.querySelectorAll("#skillList .skill");
  let skills = [];
  for (let i = 0; i < tags.length; i++) {
    skills.push(tags[i].firstChild.textContent.trim());
  }
  localStorage.setItem("seekerSkills", skills.join(","));

  alert("Profile saved!");
  loadSeekerPage(); 
}


// ---------- RESUME PAGE ----------


function toggleSkill(button) {
  button.classList.toggle("on");

  let name = button.innerText.substring(2);
  if (button.classList.contains("on")) {
    button.innerText = "✓ " + name;
  } else {
    button.innerText = "+ " + name;
  }

  let count = document.querySelectorAll(".skill-btn.on").length;
  document.getElementById("skillCount").innerText = count;
}

// before "Save to profile": put the kept skills in the hidden input
function collectSkills()
{
  let buttons = document.querySelectorAll(".skill-btn.on");
  let list = [];

  for(let i = 0; i < buttons.length; i++)
  {
    list.push(buttons[i].innerText.substring(2));
  }

  document.getElementById("skillsInput").value = list.join(", ");
  return true;
}

function showFileName() {
  let file = document.getElementById("resumeFile").files[0];
  if (file) {
    document.getElementById("fileName").innerText = file.name;
  }
}


// ---------- FIND JOBS PAGE ----------

let selectedType = "All";

function pickType(button, type) {
  let buttons = document.querySelectorAll(".filter-btn");
  for (let i = 0; i < buttons.length; i++) {
    buttons[i].classList.remove("active");
  }
  button.classList.add("active");

  selectedType = type;
  filterJobs();
}

function filterJobs() {
  let search = document.getElementById("searchBox").value.toLowerCase();
  let cards = document.querySelectorAll(".job-card");
  let shown = 0;

  for (let i = 0; i < cards.length; i++) {
    let text = cards[i].innerText.toLowerCase();
    let type = cards[i].getAttribute("data-type");

    let textOk = text.includes(search);
    let typeOk = selectedType === "All" || type === selectedType;

    if (textOk && typeOk) {
      cards[i].style.display = "flex";
      shown++;
    } else {
      cards[i].style.display = "none";
    }
  }

  document.getElementById("jobCount").innerText = shown + " jobs found";
}


// ---------- JOB DETAILS PAGE ----------

function applyJob() {
  let button = document.getElementById("applyBtn");
  button.innerText = "✓ Applied";
  button.className = "btn btn-green full-width";
  button.disabled = true;
}

function saveJob() {
  let button = document.getElementById("saveBtn");
  if (button.innerText === "Save job") {
    button.innerText = "Saved";
  } else {
    button.innerText = "Save job";
  }
}


// "Save job" with AJAX: saves or removes without reloading the page
function saveJobAjax(jobId)
{
  let xhttp = new XMLHttpRequest();

  // runs when PHP answers
  xhttp.onreadystatechange = function()
  {
    if(this.readyState == 4 && this.status == 200)
    {
      let button = document.getElementById("saveBtn");

      if(this.responseText == "saved")
      {
        button.innerText = "Saved (click to remove)";
      }
      else if(this.responseText == "removed")
      {
        button.innerText = "Save job";
      }
      else
      {
        window.location.href = "Login.php";
      }
    }
  };

  // send the job id to PHP
  xhttp.open("POST", "../../controller/SaveJobAjax.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("job_id=" + jobId);
}


// ---------- APPLICATIONS PAGE ----------

function showApp(button, title, company, status) {
  let rows = document.querySelectorAll(".app-btn");
  for (let i = 0; i < rows.length; i++) {
    rows[i].classList.remove("active");
  }
  button.classList.add("active");

  document.getElementById("appTitle").innerText = title;
  document.getElementById("appCompany").innerText = company;

  let stages = ["Applied", "Under review", "Shortlisted", "Interview", "Selected"];
  if (status === "Rejected") {
    stages = ["Applied", "Under review", "Rejected"];
  }
  let current = stages.indexOf(status);

  let html = "";
  for (let i = 0; i < stages.length; i++) {
    let type = "";
    let mark = "";

    if (i < current) {
      type = "done";
      mark = "✓";
    } else if (i === current && status === "Rejected") {
      type = "rejected";
      mark = "✕";
    } else if (i === current) {
      type = "now";
    }

    html += '<div class="stage ' + type + '"><div class="dot">' + mark + '</div> ' + stages[i] + '</div>';

    if (i < stages.length - 1) {
      let lineType = i < current ? "done" : "";
      html += '<div class="line ' + lineType + '"></div>';
    }
  }

  document.getElementById("timeline").innerHTML = html;
}


// ---------- SAVED JOBS PAGE ----------

function removeSaved(button) {
  button.parentElement.parentElement.remove();

  let left = document.querySelectorAll(".saved-card").length;
  document.getElementById("savedCount").innerText = left + " saved · sorted by match";

  if (left === 0) {
    document.getElementById("emptyBox").style.display = "block";
  }
}