<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

include "db.php";

if(!isset($_GET['student_id'])){
    echo "No student selected.";
    exit();
}

$student_id = $_GET['student_id'];

// Fetch student info
$student = $conn->query("SELECT * FROM students WHERE student_id='$student_id'")->fetch_assoc();

// Fetch attendance records
$attendance = $conn->query("SELECT ar.*, c.course_name 
                            FROM attendance_records ar 
                            JOIN courses c ON ar.course_id=c.course_id 
                            WHERE ar.student_id='$student_id'
                            ORDER BY ar.attendance_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance PDF Preview</title>
<style>
body {font-family:'Segoe UI', sans-serif; background:#f0f2f5; margin:0; padding:0;}
header {background:#2E7D32; color:white; padding:20px; text-align:center; font-size:22px;}
.container {margin:20px; background:white; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.2);}
table {width:100%; border-collapse:collapse; margin-top:20px;}
table th, table td {padding:10px; border:1px solid #ccc; text-align:left;}
table th {background:#4CAF50; color:white;}
button.download {padding:10px 20px; font-size:16px; background:#4CAF50; color:white; border:none; border-radius:8px; cursor:pointer; margin-top:15px;}
button.download:hover {background:#388E3C;}
footer {background:#2E8B57; color:white; text-align:center; padding:12px 20px; font-size:14px; margin-top:20px;}
</style>
</head>
<body>

<header>Attendance PDF Preview</header>
<div class="container">
    <p><strong>Student Name:</strong> <?php echo $student['name']; ?></p>
    <p><strong>Student ID:</strong> <?php echo $student['student_id']; ?></p>
    <p><strong>Department:</strong> <?php echo $student['department']; ?></p>

    <table>
        <tr>
            <th>Course Name</th>
            <th>Date</th>
            <th>Status</th>
            <th>Approval</th>
        </tr>
        <?php
        if($attendance->num_rows>0){
            while($row = $attendance->fetch_assoc()){
                echo "<tr>
                        <td>{$row['course_name']}</td>
                        <td>{$row['attendance_date']}</td>
                        <td>{$row['status']}</td>
                        <td>{$row['approval_status']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No attendance records found.</td></tr>";
        }
        ?>
    </table>

    <form method="POST" action="generate_pdf.php">
        <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
        <button type="submit" class="download">Download PDF</button>
    </form>
</div>

<footer>Designed by Suraiya Jahan</footer>
</body>
</html>
