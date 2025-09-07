<?php
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name       = trim($_POST['name'] ?? '');
    $admission  = trim($_POST['admission'] ?? '');
    $dob        = trim($_POST['dob'] ?? '');
    $age        = trim($_POST['age'] ?? '');
    $state      = trim($_POST['state'] ?? '');
    $university = trim($_POST['university'] ?? '');
    $course     = trim($_POST['course'] ?? '');
    $skills     = $_POST['skills'] ?? [];
    $skillsList = implode(", ", array_map('trim', $skills));

    // File upload handling
    $paymentProof = "";
    if (isset($_FILES['payment']) && $_FILES['payment']['error'] == 0) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $paymentProof = $uploadDir . basename($_FILES['payment']['name']);
        move_uploaded_file($_FILES['payment']['tmp_name'], $paymentProof);
    }

    // Save data to submissions.txt
    $data = "Name: $name | Admission: $admission | DOB: $dob | Age: $age | State: $state | University: $university | Course: $course | Skills: $skillsList | Payment Proof: $paymentProof\n";
    file_put_contents("submissions.txt", $data, FILE_APPEND);

    echo "<script>alert('✅ Enrollment submitted successfully!'); window.location.href='enrollment.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Enrollment</title>
<style>
:root {
    --primary: #2c3e50;
    --accent: rgba(13, 196, 65, 0.55);
    --light: #cdf557ff;
    --success: hsla(114, 63%, 48%, 1.00);
}
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: var(--light);
}

/* Front Page */
header {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    background: url("https://cdn.pixabay.com/photo/2017/04/05/04/44/background-2203989_1280.jpg")no-repeat center center/cover;
     color: whitesmoke;
}
header h1 { font-size: 3rem; margin-bottom: 10px; }
header button {
    background: whitesmoke;
    color: var(--accent);
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 1.2rem;
    cursor: pointer;
    transition: 0.3s;
}
header button:hover { background: #e3dedeff; }

/* Form Page */
section {
    padding: 5px  30px;
    max-width: 500px;
    margin: auto;
    background: rgba(38, 38, 39, 0.9);
    color: white;
    box-shadow: 0 0 55px #eae5e5f5;
    border-radius: 20px;
    margin-top: -40px;
    position: relative;
    z-index: 2;
}
.form-bg {
    background: url("data:image/jpeg;base64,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") no-repeat center center/cover;
    padding: 80px 20px;
}

/* Labels & Inputs */
label { display: block; margin: 12px 0 6px; font-weight: bold; }
input, select {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border: 1px solid rgba(229, 222, 222, 1);
    border-radius: 6px;
}

/* Add Skill Button */
button.add-skill {
    background: var(--accent);
    color: white;
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: -5px;
}
.skill-input { display: flex; gap: 10px; margin-bottom: 8px; }
.skill-input input { flex: 1; }
.remove-skill {
    background: red;
    color: white;
    border: none;
    padding: 6px;
    border-radius: 4px;
    cursor: pointer;
}

/* Submit Button Highlight */
button[type="submit"] {
    width: 100%;
    padding: 14px;
    font-size: 1.2rem;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, var(--accent), var(--success));
    color: white;
    cursor: pointer;
    font-weight: bold;
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.89);
    transition: all 0.3s ease-in-out;
}
button[type="submit"]:hover {
    background: linear-gradient(135deg, var(--success), var(--accent));
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}
</style>
</head>
<body>

<!-- Front Page -->
<header>
    <h1>Welcome to Course Enrollment Portal</h1>
    <p>Click below to start your enrollment</p>
    <button onclick="document.getElementById('formSection').scrollIntoView({behavior:'smooth'})">
        Start Enrollment
    </button>
</header>

<!-- Form Page with Background -->
<div class="form-bg">
<section id="formSection">
    <h2>Enrollment Form</h2>
    <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Admission Number</label>
        <input type="number" name="admission" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" id="dob" required onchange="calculateAge()">

        <label>Age</label>
        <input type="text" name="age" id="age" readonly>

        <label>State</label>
        <select name="state" id="state" required onchange="updateUniversities()">
            <option value="">-- Select State --</option>
            <option value="Telangana">Telangana</option>
            <option value="Andhra Pradesh">Andhra Pradesh</option>
            <option value="Maharashtra">Maharashtra</option>
        </select>

        <label>University</label>
        <select name="university" id="university" required>
            <option value="">-- Select University --</option>
        </select>

        <label>Course</label>
        <select name="course" required>
            <option value="">-- Select Course --</option>
            <option>AI-ML</option>
            <option>Cybersecurity</option>
            <option>Robotics</option>
        </select>

        <label>Payment Proof</label>
        <input type="file" name="payment" accept="image/*,.pdf" required>

        <label>Skills</label>
        <div id="skillsContainer">
            <div class="skill-input">
                <input type="text" name="skills[]" placeholder="Enter a skill" required>
            </div>
        </div>
        <button type="button" class="add-skill" onclick="addSkill()">+ Add More</button>

        <br><br>
        <button type="submit">Submit Enrollment</button>
    </form>
</section>
</div>

<script>
function calculateAge() {
    const dob = document.getElementById("dob").value;
    if (dob) {
        const birth = new Date(dob);
        const today = new Date();
        let age = today.getFullYear() - birth.getFullYear();
        const m = today.getMonth() - birth.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) {
            age--;
        }
        document.getElementById("age").value = age;
    }
}

const universities = {
    "Telangana": ["Osmania University", "JNTU Hyderabad"],
    "Andhra Pradesh": ["Andhra University", "SV University"],
    "Maharashtra": ["Mumbai University", "Pune University"]
};
function updateUniversities() {
    const state = document.getElementById("state").value;
    const uniSelect = document.getElementById("university");
    uniSelect.innerHTML = "<option value=''>-- Select University --</option>";
    if (state && universities[state]) {
        universities[state].forEach(u => {
            const opt = document.createElement("option");
            opt.value = u;
            opt.textContent = u;
            uniSelect.appendChild(opt);
        });
    }
}

function addSkill() {
    const container = document.getElementById("skillsContainer");
    const div = document.createElement("div");
    div.className = "skill-input";
    div.innerHTML = `<input type="text" name="skills[]" placeholder="Enter a skill" required>
                     <button type="button" class="remove-skill" onclick="removeSkill(this)">X</button>`;
    container.appendChild(div);
}
function removeSkill(btn) {
    btn.parentElement.remove();
}

function validateForm() {
    const state = document.getElementById("state").value;
    const uni = document.getElementById("university").value;
    if (!state || !uni) {
        alert("Please select both state and university.");
        return false;
    }
    return true;
}
</script>

</body>
</html>

