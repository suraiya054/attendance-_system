<?php
// manage_teachers.php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

include "db.php";

// Handle Add Teacher
if(isset($_POST['add_teacher'])){
    $teacher_id = $_POST['teacher_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "INSERT INTO teachers (teacher_id, name, email, phone, password) VALUES ('$teacher_id','$name','$email','$phone','$password')";
    $conn->query($sql);
}

// Handle Edit Teacher
if(isset($_POST['edit_teacher'])){
    $id = $_POST['id'];
    $teacher_id = $_POST['teacher_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "UPDATE teachers SET teacher_id='$teacher_id', name='$name', email='$email', phone='$phone', password='$password' WHERE id='$id'";
    $conn->query($sql);
}

// Handle Delete Teacher
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $sql = "DELETE FROM teachers WHERE id='$id'";
    $conn->query($sql);
}

// Fetch all teachers
$teachers = $conn->query("SELECT * FROM teachers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Teachers</title>
<style>
body {margin:0; font-family:'Segoe UI', sans-serif; background:#e8f5e9;}
header {padding:20px; text-align:center; background:#2E7D32; color:white; font-size:24px; font-weight:bold;}
.container {display:flex; margin:20px;}
.sidebar {width:220px; background:#1B5E20; color:white; padding:20px; border-radius:15px;}
.sidebar button {width:100%; padding:10px; margin-bottom:10px; border:none; border-radius:8px; cursor:pointer; background:#4CAF50; color:white; font-size:15px;}
.sidebar button:hover {background:#388E3C;}
.main {flex:1; background:white; border-radius:15px; padding:20px; box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h2 {margin-top:0;}
table {width:100%; border-collapse:collapse; margin-top:20px;}
table th, table td {padding:10px; border:1px solid #ccc; text-align:left;}
table th {background:#4CAF50; color:white;}
.form-group {margin-bottom:10px;}
.form-group label {display:block; margin-bottom:5px; font-weight:bold;}
.form-group input {width:100%; padding:8px; border-radius:6px; border:1px solid #ccc;}
button.submit {background:#4CAF50; color:white; padding:8px 15px; border:none; border-radius:6px; cursor:pointer;}
button.submit:hover {background:#388E3C;}
a.delete {color:red; text-decoration:none;}
a.delete:hover {text-decoration:underline;}
a.edit {color:blue; text-decoration:none;}
a.edit:hover {text-decoration:underline;}
footer {background:#2E8B57; color:white; text-align:center; padding:12px 20px; font-size:14px;}
</style>
</head>
<body>

<header>Manage Teachers</header>
<div class="container">
    <div class="sidebar">
        <button onclick="showSection('view')">View Teachers</button>
        <button onclick="showSection('add')">Add Teacher</button>
    </div>

    <div class="main">
        <!-- View Teachers -->
        <div id="view" class="section">
            <h2>All Teachers</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Teacher ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
                <?php if($teachers->num_rows > 0){
                    while($row = $teachers->fetch_assoc()){
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['teacher_id']}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>
                                    <a href='?edit={$row['id']}' class='edit'>Edit</a> | 
                                    <a href='?delete={$row['id']}' class='delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No teachers found.</td></tr>";
                } ?>
            </table>
        </div>

        <!-- Add/Edit Teacher -->
        <div id="add" class="section" style="display:none;">
            <h2><?php echo isset($_GET['edit']) ? "Edit Teacher" : "Add Teacher"; ?></h2>
            <?php
            if(isset($_GET['edit'])){
                $id = $_GET['edit'];
                $t = $conn->query("SELECT * FROM teachers WHERE id='$id'")->fetch_assoc();
            }
            ?>
            <form method="POST">
                <div class="form-group">
                    <label>Teacher ID</label>
                    <input type="text" name="teacher_id" required value="<?php echo isset($t) ? $t['teacher_id'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" required value="<?php echo isset($t) ? $t['name'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required value="<?php echo isset($t) ? $t['email'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" required value="<?php echo isset($t) ? $t['phone'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" required value="<?php echo isset($t) ? $t['password'] : ''; ?>">
                </div>
                <button type="submit" class="submit" name="<?php echo isset($t) ? 'edit_teacher' : 'add_teacher'; ?>">
                    <?php echo isset($t) ? 'Update Teacher' : 'Add Teacher'; ?>
                </button>
            </form>
        </div>
    </div>
</div>

<footer>Designed by Suraiya Jahan</footer>

<script>
function showSection(id){
    document.querySelectorAll('.section').forEach(s => s.style.display='none');
    document.getElementById(id).style.display='block';
}
// If editing, show add/edit section
<?php if(isset($_GET['edit'])){ echo "showSection('add');"; } ?>
</script>

</body>
</html>
