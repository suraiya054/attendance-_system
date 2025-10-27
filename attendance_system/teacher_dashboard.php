<?php
session_start();
if(!isset($_SESSION['teacher_id'])){
    header("Location: teacher_login.php");
    exit();
}

include "db.php";

$teacher_id = $_SESSION['teacher_id'];

// Fetch teacher info
$teacher = $conn->query("SELECT * FROM teachers WHERE teacher_id='$teacher_id'")->fetch_assoc();
$teacher_name = $teacher['name'];

// Handle approve/reject request
if(isset($_POST['action']) && isset($_POST['record_id'])){
    $record_id = $_POST['record_id'];
    $action = $_POST['action']; // Approve or Reject
    $approval_status = ($action == 'Approve') ? 'Approved' : 'Rejected';
    $conn->query("UPDATE attendance_records SET approval_status='$approval_status', approved=1 WHERE record_id='$record_id'");
    $msg = "Attendance $approval_status successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {margin:0; font-family:'Segoe UI', sans-serif; background:#f0f2f5;}
header {display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background: #2E7D32; color:white;}
header h1 {margin:0; font-size:22px; display:flex; align-items:center;}
header h1 img {width:32px; margin-right:10px;}
.container {display:flex; margin:20px;}
.sidebar {width:220px; background:#1B5E20; color:white; padding:20px; border-radius:15px; margin-right:20px;}
.sidebar h3 {margin-top:0; margin-bottom:15px; display:flex; align-items:center;}
.sidebar h3 img {width:24px; margin-right:10px;}
.sidebar button {width:100%; padding:10px; margin-bottom:10px; border:none; border-radius:10px; cursor:pointer; background:#4CAF50; color:white; font-size:15px; display:flex; align-items:center;}
.sidebar button img {width:20px; margin-right:10px;}
.sidebar button:hover {background:#388E3C;}
.main {flex:1; background:white; border-radius:15px; padding:20px; box-shadow:0 5px 20px rgba(0,0,0,0.1);}
table {width:100%; border-collapse:collapse; margin-top:20px;}
table th, table td {padding:10px; border:1px solid #ccc; text-align:left;}
table th {background:#4CAF50; color:white;}
button.approve {background:#4CAF50; color:white; border:none; padding:6px 12px; border-radius:5px; cursor:pointer;}
button.reject {background:#E53935; color:white; border:none; padding:6px 12px; border-radius:5px; cursor:pointer;}
.message {margin-top:10px; font-weight:bold; color:#2E7D32;}
footer {background:#2E8B57; color:white; text-align:center; padding:12px 20px; font-size:14px;}
</style>
</head>
<body>

<header>
    <h1><img src="dashboard_icon.png" alt="Dashboard Icon">Teacher Dashboard</h1>
</header>

<div class="container">
    <div class="sidebar">
        <h3>Hello, <?php echo htmlspecialchars($teacher_name); ?></h3>
        <button onclick="showSection('dashboard')"><img src="dashboard_icon.png">Dashboard</button>
        <button onclick="showSection('attendance_requests')"><img src="attendance_icon.png">View Attendance Requests</button>
        <button onclick="location.href='logout.php'"><img src="logout_icon.png">Logout</button>
    </div>

    <div class="main">
        <!-- Dashboard Section -->
        <div id="dashboard" class="section">
            <h2>Welcome to Attendance Management System</h2>
        </div>

        <!-- Attendance Requests Section -->
        <div id="attendance_requests" class="section" style="display:none;">
            <h2>Pending Attendance Requests</h2>
            <?php if(isset($msg)) echo '<p class="message">'.$msg.'</p>'; ?>
            <table>
                <tr>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
                <?php
                $requests = $conn->query("SELECT ar.record_id, s.name as student_name, c.course_name, ar.attendance_date
                                          FROM attendance_records ar
                                          JOIN students s ON ar.student_id=s.student_id
                                          JOIN courses c ON ar.course_id=c.course_id
                                          WHERE ar.approval_status='Pending'
                                          ORDER BY ar.attendance_date DESC");
                if($requests->num_rows>0){
                    while($row = $requests->fetch_assoc()){
                        echo '<tr>
                                <td>'.$row['student_name'].'</td>
                                <td>'.$row['course_name'].'</td>
                                <td>'.$row['attendance_date'].'</td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="record_id" value="'.$row['record_id'].'">
                                        <button type="submit" name="action" value="Approve" class="approve">Approve</button>
                                        <button type="submit" name="action" value="Reject" class="reject">Reject</button>
                                    </form>
                                </td>
                              </tr>';
                    }
                } else {
                    echo '<tr><td colspan="4">No pending attendance requests.</td></tr>';
                }
                ?>
            </table>
        </div>
    </div>
</div>

<footer>Designed by Suraiya Jahan</footer>

<script>
function showSection(sectionId){
    document.querySelectorAll('.section').forEach(sec=>sec.style.display='none');
    document.getElementById(sectionId).style.display='block';
}
</script>
</body>
</html>
