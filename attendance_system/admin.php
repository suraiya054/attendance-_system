<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
* {margin:0; padding:0; box-sizing:border-box;}
html, body {height:100%; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body {display:flex; background: url('background.jpg') no-repeat center center/cover; position:relative;}
body::before {content:''; position:absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.4); z-index:1;}

/* Sidebar */
.sidebar {
    position:relative; z-index:2;
    width:250px; height:100vh;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    padding:20px;
    display:flex; flex-direction:column;
    box-shadow: 4px 0 20px rgba(0,0,0,0.4);
}
.sidebar h2 {
    text-align:center; color:#fff; margin-bottom:30px;
}
.sidebar a {
    display:block; padding:12px 15px; margin:8px 0;
    background:rgba(255,255,255,0.1);
    border-radius:10px;
    color:#fff; text-decoration:none; font-weight:500;
    transition:0.3s;
}
.sidebar a:hover {
    background:#4CAF50; transform:translateX(5px);
}

/* Main content */
.main {
    position:relative; z-index:2;
    flex:1; padding:30px;
    color:#fff;
}
.main h1 {
    font-size:28px; margin-bottom:20px;
}
.card-container {
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}
.card {
    background:rgba(255,255,255,0.18);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    padding:20px;
    border-radius:15px;
    text-align:center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    transition:0.3s;
}
.card:hover { transform:translateY(-5px); }
.card h3 { margin-bottom:10px; }

/* Logout */
.logout {
    margin-top:auto;
    text-align:center;
}
.logout a {
    display:block; padding:12px; background:#e74c3c;
    color:#fff; border-radius:10px; text-decoration:none;
    transition:0.3s;
}
.logout a:hover { background:#c0392b; }
</style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="view_students.php">👨‍🎓 View Students</a>
        <a href="manage_teachers.php">👩‍🏫 Manage Teachers</a>
        <a href="attendance_records.php">📝 Attendance Records</a>
        <a href="add_notice.php">📢 Add Notice</a>
        <a href="settings.php">⚙ Settings</a>
        <div class="logout">
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>

    <!-- Main content -->
    <div class="main">
        <h1>Welcome, <?php echo $_SESSION['admin_username']; ?> 👋</h1>
        <div class="card-container">
            <div class="card">
                <h3>Students</h3>
                <p>View and manage student accounts.</p>
            </div>
            <div class="card">
                <h3>Teachers</h3>
                <p>Manage teacher profiles and logins.</p>
            </div>
            <div class="card">
                <h3>Attendance</h3>
                <p>Track and approve attendance records.</p>
            </div>
            <div class="card">
                <h3>Notices</h3>
                <p>Create and publish new notices.</p>
            </div>
        </div>
    </div>
</body>
</html>
