<?php
include './config.php';
$post_id = $_GET['post_id'];
$category = $_GET['cat_id'];

$select  = "SELECT * FROM post  WHERE post_id=$post_id";
$run  = mysqli_query($con, $select);
$data = mysqli_fetch_assoc($run);

unlink('upload/' . $data['post_img']);



$delete  = "DELETE FROM post  WHERE post_id=$post_id;";
$delete .= "UPDATE category SET post=post-1 WHERE category_id=$category";
$result = mysqli_multi_query($con, $delete) or die("Query Failed..");
if ($result) {
    header("location:{$hostname}/admin/post.php");
}
