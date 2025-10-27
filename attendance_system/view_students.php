<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","attendance_db");
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

// Handle Delete
if(isset($_GET['delete_id'])){
    $delete_id = $_GET['delete_id'];
    $conn->query("DELETE FROM students WHERE student_id='$delete_id'");
    header("Location: view_students.php");
    exit();
}

// Handle Add Student
if(isset($_POST['add_student'])){
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $batch = $_POST['batch'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $conn->query("INSERT INTO students(student_id,name,department,batch,email,phone,password)
                  VALUES('$student_id','$name','$department','$batch','$email','$phone','$password')");
    header("Location: view_students.php");
    exit();
}

// Handle Edit Student
if(isset($_POST['edit_student'])){
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $batch = $_POST['batch'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $conn->query("UPDATE students SET name='$name', department='$department', batch='$batch',
                 email='$email', phone='$phone', password='$password' WHERE student_id='$student_id'");
    header("Location: view_students.php");
    exit();
}

// Fetch students
$result = $conn->query("SELECT * FROM students ORDER BY student_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Students</title>
<style>
body {font-family:'Segoe UI', sans-serif; background:#e8f5e9; margin:0;}
header {background:#2E7D32; color:white; padding:20px; text-align:center; font-size:24px; font-weight:bold;}
.container {padding:20px;}
h2 {color:#2E7D32; margin-bottom:20px;}
table {width:100%; border-collapse:collapse; background:white; box-shadow:0 2px 10px rgba(0,0,0,0.2);}
th, td {border:1px solid #ccc; padding:10px; text-align:center;}
th {background:#2E7D32; color:white;}
tr:nth-child(even) {background:#f1f8e9;}
button, input[type="submit"] {padding:8px 15px; border:none; border-radius:5px; cursor:pointer; font-weight:bold;}
button.edit {background:#4CAF50; color:white;}
button.delete {background:#E53935; color:white;}
button.add {background:#1B5E20; color:white; margin-bottom:10px;}
button:hover {opacity:0.9;}
.form-popup {display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); 
             background:white; padding:30px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.3);}
.form-popup h3 {margin-bottom:20px; color:#2E7D32;}
.form-popup input, .form-popup select {width:100%; padding:10px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc;}
.close-btn {background:#E53935; color:white; width:100%; margin-top:10px;}
a.back {display:inline-block; margin-top:20px; text-decoration:none; color:white; background:#2E7D32; padding:10px 20px; border-radius:8px;}
a.back:hover {background:#1B5E20;}
</style>
<script>
function openForm(type, student=null){
    document.getElementById("formPopup").style.display="block";
    document.getElementById("formType").value = type;
    if(type=="add"){
        document.getElementById("popupTitle").innerText="Add Student";
        document.getElementById("student_id").value="";
        document.getElementById("name").value="";
        document.getElementById("department").value="";
        document.getElementById("batch").value="";
        document.getElementById("email").value="";
        document.getElementById("phone").value="";
        document.getElementById("password").value="";
    } else if(type=="edit" && student){
        document.getElementById("popupTitle").innerText="Edit Student";
        document.getElementById("student_id").value=student.student_id;
        document.getElementById("name").value=student.name;
        document.getElementById("department").value=student.department;
        document.getElementById("batch").value=student.batch;
        document.getElementById("email").value=student.email;
        document.getElementById("phone").value=student.phone;
        document.getElementById("password").value=student.password;
    }
}
function closeForm(){ document.getElementById("formPopup").style.display="none"; }
</script>
</head>
<body>
<header>Admin Panel - Students</header>
<div class="container">

    <button class="add" onclick="openForm('add')">➕ Add Student</button>

    <table>
        <tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Department</th>
            <th>Batch</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
        <?php while($row=$result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['student_id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['department']); ?></td>
            <td><?php echo htmlspecialchars($row['batch']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td>
                <button class="edit" onclick='openForm("edit", <?php echo json_encode($row); ?>)'>Edit</button>
                <a href="view_students.php?delete_id=<?php echo $row['student_id']; ?>" onclick="return confirm('Are you sure?')">
                    <button class="delete">Delete</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a class="back" href="admin.php">⬅ Back to Dashboard</a>
</div>

<!-- Popup Form -->
<div class="form-popup" id="formPopup">
    <h3 id="popupTitle"></h3>
    <form method="POST" style="text-align:left;">
        <input type="hidden" id="formType" name="formType">
        <label>Student ID</label>
        <input type="text" id="student_id" name="student_id" required>
        <label>Name</label>
        <input type="text" id="name" name="name" required>
        <label>Department</label>
        <select id="department" name="department" required>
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
        <label>Batch</label>
        <input type="text" id="batch" name="batch" required>
        <label>Email</label>
        <input type="email" id="email" name="email" required>
        <label>Phone</label>
        <input type="text" id="phone" name="phone" required>
        <label>Password</label>
        <input type="text" id="password" name="password" required>

        <input type="submit" id="submitBtn" name="" value="Save" style="background:#2E7D32; color:white; width:100%; font-weight:bold; cursor:pointer; padding:10px; border-radius:8px; border:none;">
        <button type="button" class="close-btn" onclick="closeForm()">Close</button>
    </form>
</div>
</body>
</html>
