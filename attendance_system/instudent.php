<?php
session_start();
if(!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

include "db.php"; // Database connection
$student_id = $_SESSION['student_id'];

// Fetch student info
$student_sql = "SELECT name, department FROM students WHERE student_id='$student_id'";
$student_result = $conn->query($student_sql);
$student = $student_result->fetch_assoc();
$student_name = $student['name'];
$student_dept = $student['department'];

// Fetch courses for department
$course_sql = "SELECT * FROM courses WHERE department='$student_dept'";
$course_result = $conn->query($course_sql);

// Fetch attendance records
$record_sql = "SELECT ar.attendance_date, ar.status, c.course_name 
               FROM attendance_records ar 
               JOIN courses c ON ar.course_id = c.course_id 
               WHERE ar.student_id = '$student_id'
               ORDER BY ar.attendance_date DESC";
$record_result = $conn->query($record_sql);

// Notifications
$notif_sql = "SELECT * FROM notifications WHERE student_id='$student_id' ORDER BY created_at DESC";
$notif_result = $conn->query($notif_sql);
$unread_count = 0;
if($notif_result->num_rows > 0){
    while($row = $notif_result->fetch_assoc()){
        if($row['status']=='unread') $unread_count++;
    }
}

// Handle course selection
$course_msg = "";
if(isset($_POST['select_course'])){
    $_SESSION['selected_course'] = $_POST['course_id'];
    $course_msg = "Course has been selected!";
}
$selected_course_id = $_SESSION['selected_course'] ?? '';
$selected_course_name = '';
if($selected_course_id){
    $res = $conn->query("SELECT course_name FROM courses WHERE course_id='$selected_course_id'");
    if($res && $res->num_rows>0){
        $selected_course_name = $res->fetch_assoc()['course_name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {margin:0; font-family:'Segoe UI', sans-serif; background:#f0f2f5;}
header {display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#2E7D32; color:white;}
header h1 {margin:0; font-size:22px; display:flex; align-items:center;}
header h1 img {width:32px; margin-right:10px;}
.notif {position:relative; cursor:pointer;}
.notif img {width:28px;}
.badge {position:absolute; top:-5px; right:-5px; background:red; color:white; font-size:12px; padding:2px 6px; border-radius:50%; font-weight:bold;}
.notif-dropdown {display:none; position:absolute; right:0; top:35px; background:white; color:black; min-width:300px; border-radius:8px; box-shadow:0 5px 20px rgba(0,0,0,0.2); z-index:1000; max-height:300px; overflow-y:auto;}
.notif-dropdown p {padding:10px; margin:0; border-bottom:1px solid #ddd; font-size:14px;}
.notif-dropdown p:last-child {border-bottom:none;}
.notif:hover .notif-dropdown {display:block;}
.read {background:#f0f0f0; color:#555;}
.container {display:flex; margin:20px;}
.sidebar {width:220px; background:#1B5E20; color:white; padding:20px; border-radius:15px; margin-right:20px;}
.sidebar h3 {margin-top:0; margin-bottom:15px; display:flex; align-items:center;}
.sidebar h3 img {width:24px; margin-right:10px;}
.sidebar button {width:100%; padding:10px; margin-bottom:10px; border:none; border-radius:10px; cursor:pointer; background:#4CAF50; color:white; font-size:15px; display:flex; align-items:center;}
.sidebar button img {width:20px; margin-right:10px;}
.sidebar button:hover {background:#388E3C;}
.main {flex:1; background:white; border-radius:15px; padding:20px; box-shadow:0 5px 20px rgba(0,0,0,0.1);}
.main h2 {margin-top:0;}
.form-group {margin-bottom:15px;}
.form-group label {display:block; margin-bottom:5px; font-weight:bold;}
.form-group select, .form-group input {width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; font-size:14px;}
.attendance-buttons button {padding:10px 20px; margin-right:10px; border:none; border-radius:8px; cursor:pointer; background:#4CAF50; color:white; font-weight:bold;}
.attendance-buttons button.absent {background:#E53935;}
.attendance-buttons button:hover {opacity:0.9;}
table {width:100%; border-collapse:collapse; margin-top:20px;}
table th, table td {padding:10px; border:1px solid #ccc; text-align:left;}
table th {background:#4CAF50; color:white;}
.message {margin:10px 0; color:green; font-weight:bold;}
footer {background:#2E8B57; color:white; text-align:center; padding:12px 20px; font-size:14px; letter-spacing:0.5px; box-shadow:0 -2px 10px rgba(0,0,0,0.2);}
</style>
</head>
<body>

<header>
    <h1><img src="dashboard_icon.png" alt="Dashboard Icon">Attendance Management System</h1>
    <div class="notif">
        <img src="notification_icon.png" alt="Notifications">
        <?php if($unread_count>0) echo '<span class="badge">'.$unread_count.'</span>'; ?>
        <div class="notif-dropdown">
            <?php
            if($notif_result->num_rows > 0){
                $notif_result->data_seek(0);
                while($row = $notif_result->fetch_assoc()){
                    $cls = ($row['status']=='read')?'read':''; 
                    echo '<p class="'.$cls.'">'.$row['message'].'<br><small>'.date('d-m-Y H:i', strtotime($row['created_at'])).'</small></p>';
                }
            } else {
                echo '<p>No notifications</p>';
            }
            ?>
        </div>
    </div>
</header>

<div class="container">
    <div class="sidebar">
        <h3><img src="dashboard_icon.png" alt="Dashboard Icon">Hello, <?php echo htmlspecialchars($student_name); ?></h3>
        <button onclick="showSection('welcome')"><img src="dashboard_icon.png" alt="">Dashboard</button>
        <button onclick="showSection('courses')"><img src="course_icon.png" alt="">Select Courses</button>
        <button onclick="showSection('attendance')"><img src="attendance_icon.png" alt="">Mark Attendance</button>
        <button onclick="showSection('report')"><img src="report_icon.png" alt="">View Report</button>
        <button onclick="location.href='logout.php'"><img src="logout_icon.png" alt="">Logout</button>
    </div>

    <div class="main">
        <!-- Welcome -->
        <div id="welcome" class="section">
            <h2>Welcome to attendance panel</h2>
        </div>

        <!-- Select Courses -->
        <div id="courses" class="section" style="display:none;">
            <h2>Select Course</h2>
            <?php if($course_msg) echo '<div class="message">'.$course_msg.'</div>'; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Available Courses (<?php echo $student_dept; ?>)</label>
                    <select name="course_id" required>
                        <option value="">Select Course</option>
                        <?php
                        if($course_result && $course_result->num_rows>0){
                            while($row = $course_result->fetch_assoc()){
                                echo '<option value="'.$row['course_id'].'" '.($selected_course_id==$row['course_id']?'selected':'').'>'.$row['course_name'].'</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name="select_course">Select Course</button>
            </form>
        </div>

        <!-- Mark Attendance -->
        <div id="attendance" class="section" style="display:none;">
            <h2>Mark Attendance</h2>
            <?php if(!$selected_course_id) echo '<div class="message">Please select a course first.</div>'; ?>
            <form id="attendanceForm">
                <div class="form-group">
                    <label>Course</label>
                    <input type="text" value="<?php echo htmlspecialchars($selected_course_name); ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="attendance_date" required>
                </div>
                <div class="attendance-buttons">
                    <button type="button" onclick="submitAttendance('Present')">Present</button>
                    <button type="button" class="absent" onclick="submitAttendance('Absent')">Absent</button>
                </div>
            </form>
            <div id="attendance_msg" class="message"></div>
        </div>

        <!-- Attendance Report -->
        <div id="report" class="section" style="display:none;">
            <h2>Attendance Report</h2>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Course</th>
                    <th>Status</th>
                </tr>
                <?php
                if($record_result->num_rows>0){
                    while($row = $record_result->fetch_assoc()){
                        echo '<tr>
                                <td>'.$row['attendance_date'].'</td>
                                <td>'.$row['course_name'].'</td>
                                <td>'.$row['status'].'</td>
                            </tr>';
                    }
                } else {
                    echo '<tr><td colspan="3">No attendance records yet.</td></tr>';
                }
                ?>
            </table>
        </div>
    </div>
</div>

<footer>Designed by Suraiya Jahan</footer>

<script>
function showSection(sectionId) {
    document.querySelectorAll('.section').forEach(sec => sec.style.display='none');
    document.getElementById(sectionId).style.display='block';
}

// AJAX Attendance submission
function submitAttendance(status){
    const date = document.querySelector('input[name="attendance_date"]').value;
    const course_id = <?php echo $selected_course_id ? $selected_course_id : 'null'; ?>;
    if(!course_id){
        alert("Please select a course first.");
        return;
    }
    if(!date){
        alert("Please select a date.");
        return;
    }
    const formData = new FormData();
    formData.append('attendance_date', date);
    formData.append('course_id', course_id);
    formData.append('status', status);

    fetch('mark_attendance.php', {method:'POST', body:formData})
    .then(res=>res.text())
    .then(data=>{
        document.getElementById('attendance_msg').innerHTML = "Attendance given successfully!<br>Wait for the approval!";
    });
}
</script>
</body>
</html>
