<?php
session_start();
include "db.php"; // Database connection

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $name = $conn->real_escape_string($_POST['name']);
    $department = $conn->real_escape_string($_POST['department']);
    $batch = $conn->real_escape_string($_POST['batch']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $password = $conn->real_escape_string($_POST['password']);

    // Check if student ID or email already exists
    $check = $conn->query("SELECT * FROM students WHERE student_id='$student_id' OR email='$email'");
    if ($check->num_rows > 0) {
        $error = "Student ID or Email already exists!";
    } else {
        $insert = $conn->query("INSERT INTO students (student_id, name, department, batch, email, phone, password) VALUES ('$student_id', '$name', '$department', '$batch', '$email', '$phone', '$password')");
        if ($insert) {
            $success = "Registration successful! You can now <a href='student_login.php'>login</a>.";
        } else {
            $error = "Registration failed! Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Registration</title>
<style>
* {margin:0; padding:0; box-sizing:border-box;}
html, body {height:100%; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body {display:flex; justify-content:center; align-items:center; background: url('background.jpg') no-repeat center center/cover; position: relative;}
body::before {content:''; position:absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.4); z-index:1;}

.form-box {
    position: relative; z-index:2;
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    padding: 40px 50px;
    border-radius: 20px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.5);
    width: 400px;
    animation: fadeIn 1s ease-in-out;
}

h2 { text-align:center; color:#fff; margin-bottom:30px; }

.input-group { 
    display:flex; align-items:center; margin-bottom:20px; 
    background:rgba(255,255,255,0.1); border-radius:10px; padding:5px 10px; 
    border: 1px solid rgba(255,255,255,0.5);
}
.input-group img { width:20px; margin-right:10px; }
.input-group input, .input-group select { 
    width:100%; border:none; outline:none; padding:10px; 
    background:none; color:white; font-size:15px; 
}
.input-group input::placeholder, .input-group select { color: rgba(255,255,255,0.8); }
.input-group select option { color:#000; } /* dropdown text visible */

button { width:100%; padding:12px; background:#4CAF50; color:white; border:none;
    border-radius:12px; font-size:16px; font-weight:600; cursor:pointer; transition:0.4s; margin-top:10px;
}
button:hover { background:#388E3C; transform:translateY(-2px); }

.link { text-align:center; margin-top:15px; color:white; font-size:14px; }
.link a { color:#FFD700; text-decoration:none; }
.link a:hover { text-decoration:underline; }

.error {color:red; text-align:center; margin-bottom:10px;}
.success {color:lightgreen; text-align:center; margin-bottom:10px;}

@keyframes fadeIn { from{opacity:0; transform:translateY(-20px);} to{opacity:1; transform:translateY(0);} }
</style>
</head>
<body>
<div class="form-box">
    <h2>Student Registration</h2>

    <?php if($error) echo '<div class="error">'.$error.'</div>'; ?>
    <?php if($success) echo '<div class="success">'.$success.'</div>'; ?>

    <form method="POST">
        <div class="input-group">
            <img src="student_icon.png" alt="Student Icon">
            <input type="text" name="name" placeholder="Full Name" required>
        </div>
        <div class="input-group">
            <img src="id_icon.png" alt="ID Icon">
            <input type="text" name="student_id" placeholder="Student ID" required>
        </div>
        <div class="input-group">
            <img src="department_icon.png" alt="Department Icon">
            <select name="department" required>
                <option value="">Select Department</option>
                <option value="">Select Department</option>
                <option value="Computer Engineering">Computer Engineering</option>
                <option value="Electrical Engineering">Electrical Engineering</option>
                <option value="Civil Engineering">Civil Engineering</option>
                <option value="Mechanical Engineering">Mechanical Engineering</option>
                <option value="Science">Science</option>
                <option value="Business">Business</option>
                <option value="Agriculture">Agriculture</option>
                <option value="Nursing">Nursing</option>
                <option value="English">English</option>
            </select>
        </div>
        <div class="input-group">
            <img src="batch_icon.png" alt="Batch Icon">
            <input type="text" name="batch" placeholder="Batch" required>
        </div>
        <div class="input-group">
            <img src="email_icon.png" alt="Email Icon">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="input-group">
            <img src="phone_icon.png" alt="Phone Icon">
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>
        <div class="input-group">
            <img src="password_icon.png" alt="Password Icon">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit">Register</button>
    </form>
    <div class="link">
        Already registered? <a href="student_login.php">Login here</a>
    </div>
</div>
</body>
</html>
