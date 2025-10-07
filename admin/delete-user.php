<?php
include './config.php';
$user_id = $_GET['user_id'];
$delete  = "DELETE FROM user  WHERE user_id=$user_id";
$result = mysqli_query($con, $delete) or die("Query Failed..");
if ($result) {
    header("location:{$hostname}/admin/users.php");
}
