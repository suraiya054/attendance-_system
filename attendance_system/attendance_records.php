<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

include "db.php";

// Fetch all students for attendance table
$students = $conn->query("SELECT * FROM students ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance Records</title>
<style>
body {margin:0; font-family:'Segoe UI', sans-serif; background:#e8f5e9;}
header {padding:20px; text-align:center; background:#2E7D32; color:white; font-size:24px; font-weight:bold;}
.container {margin:20px;}
table {width:100%; border-collapse:collapse; margin-top:20px;}
table th, table td {padding:10px; border:1px solid #ccc; text-align:left;}
table th {background:#4CAF50; color:white;}
a.pdf {color:#4CAF50; text-decoration:none; font-weight:bold;}
a.pdf:hover {text-decoration:underline;}
footer {background:#2E8B57; color:white; text-align:center; padding:12px 20px; font-size:14px;}
</style>
</head>
<body>

<header>Attendance Records</header>
<div class="container">
    <table>
        <tr>
            <th>Student Name</th>
            <th>Student ID</th>
            <th>Department</th>
            <th>Action</th>
        </tr>
        <?php if($students->num_rows>0){
            while($s = $students->fetch_assoc()){
                echo "<tr>
                        <td>{$s['name']}</td>
                        <td>{$s['student_id']}</td>
                        <td>{$s['department']}</td>
                        <td><a class='pdf' href='attendance_pdf.php?student_id={$s['student_id']}'>Download PDF</a></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No students found.</td></tr>";
        } ?>
    </table>
</div>

<footer>Designed by Suraiya Jahan</footer>
</body>
</html>
