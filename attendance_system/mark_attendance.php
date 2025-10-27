<?php
session_start();
if(!isset($_SESSION['student_id'])){
    exit("Unauthorized");
}
include "db.php";

$student_id = $_SESSION['student_id'];
$course_id = $_POST['course_id'] ?? null;
$attendance_date = $_POST['attendance_date'] ?? null;
$status = $_POST['status'] ?? null;

if($course_id && $attendance_date && $status){
    $course_id = intval($course_id);
    $status = $conn->real_escape_string($status);
    $attendance_date = $conn->real_escape_string($attendance_date);

    $sql = "INSERT INTO attendance_records (student_id, course_id, attendance_date, status, approved) 
            VALUES ('$student_id', '$course_id', '$attendance_date', '$status', 0)";
    $conn->query($sql);
    echo "Success";
}
?>
