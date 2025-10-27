<?php
session_start();
include "db.php"; // Database connection

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM students WHERE student_id='$student_id' AND password='$password' LIMIT 1";
    $result = $conn->query($sql);

    if($result->num_rows === 1){
        $row = $result->fetch_assoc();
        // Set session variables
        $_SESSION['student_id'] = $row['student_id'];
        $_SESSION['student_name'] = $row['student_name'];
        $_SESSION['student_department'] = $row['department'];

        header("Location: instudent.php");
        exit();
    } else {
        $error = "Invalid Student ID or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Login</title>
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
    width: 350px;
    animation: fadeIn 1s ease-in-out;
}

h2 { text-align:center; color:#fff; margin-bottom:30px; }

.input-group { 
    display:flex; align-items:center; margin-bottom:20px; 
    background:rgba(255,255,255,0.1); border-radius:10px; padding:5px 10px; 
    border: 1px solid rgba(255,255,255,0.5);
}
.input-group img { width:20px; margin-right:10px; }
.input-group input { 
    width:100%; border:none; outline:none; padding:10px; 
    background:none; color:white; font-size:15px; 
}
.input-group input::placeholder { color: rgba(255,255,255,0.8); }

button {
    width:100%; padding:12px; background:#4CAF50; color:white; border:none;
    border-radius:12px; font-size:16px; font-weight:600; cursor:pointer; transition:0.4s; margin-top:10px;
}
button:hover { background:#388E3C; transform:translateY(-2px); }

.link { text-align:center; margin-top:15px; color:white; font-size:14px; }
.link a { color:#FFD700; text-decoration:none; }
.link a:hover { text-decoration:underline; }

.error {color:red; text-align:center; margin-bottom:10px;}

@keyframes fadeIn { from{opacity:0; transform:translateY(-20px);} to{opacity:1; transform:translateY(0);} }
</style>
</head>
<body>
<div class="form-box">
    <h2>Student Login</h2>

    <?php if($error) echo '<div class="error">'.$error.'</div>'; ?>

    <form method="POST">
        <div class="input-group">
            <img src="student_icon.png" alt="Student Icon">
            <input type="text" name="student_id" placeholder="Student ID" required>
        </div>
        <div class="input-group">
            <img src="password_icon.png" alt="Password Icon">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit">Login</button>
    </form>
    <div class="link">
        Not registered? <a href="student_register.php">Register here</a>
    </div>
</div>
</body>
</html>
