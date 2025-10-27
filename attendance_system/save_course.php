<?php
session_start();
if(!isset($_SESSION['student_id'])) {
    exit('No session');
}

include "db.php";

$student_id = $_SESSION['student_id'];
$course_id = $_POST['course_id'] ?? '';

if($course_id != ''){
    // Check if already selected
    $check_sql = "SELECT * FROM student_courses WHERE student_id='$student_id' AND course_id='$course_id'";
    $check_result = $conn->query($check_sql);
    if($check_result->num_rows == 0){
        $insert_sql = "INSERT INTO student_courses (student_id, course_id) VALUES ('$student_id', '$course_id')";
        $conn->query($insert_sql);
    }
    echo "success";
}
?>
