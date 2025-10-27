<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $teacher_id = $_POST['teacher_id'];
    $password   = $_POST['password'];

    // Fetch teacher data
    $stmt = $conn->prepare("SELECT * FROM teachers WHERE teacher_id=? AND password=?");
    $stmt->bind_param("ss", $teacher_id, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $teacher = $result->fetch_assoc();

        // Save login session
        $_SESSION['teacher_id'] = $teacher['teacher_id'];
        $_SESSION['teacher_name'] = $teacher['name'];

        // Redirect to dashboard
        header("Location: teacher_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid ID or Password'); window.location='teacher_login.php';</script>";
    }
}
?>
