<?php
include './config.php';
$cat_id = $_GET['cat_id'];
$delete  = "DELETE FROM category  WHERE category_id=$cat_id";
$result = mysqli_query($con, $delete) or die("Query Failed..");
if ($result) {
    header("location:{$hostname}/admin/category.php");
}
