<?php
session_start();
if(!isset($_SESSION['teacher_id'])){
    header("Location: teacher_login.php");
    exit();
}
include "db.php";

if(isset($_POST['record_id']) && isset($_POST['action'])){
    $record_id = $_POST['record_id'];
    $action = $_POST['action'];

    if($action == "approve"){
        $status = "Approved";
    } else {
        $status = "Rejected";
    }

    $update_sql = "UPDATE attendance_records SET approval_status='$status' WHERE record_id='$record_id'";
    $conn->query($update_sql);
}

header("Location: teacher_dashboard.php");
exit();
?>
