<?php
include './config.php';

session_start();
$post_title = mysqli_real_escape_string($con, $_POST['post_title']);
$postdesc = mysqli_real_escape_string($con, $_POST['postdesc']);
$category = mysqli_real_escape_string($con, $_POST['category']);
$date  = date("d M, Y");
$author =  $_SESSION['user_id'];

//   image login 
if (isset($_FILES['fileToUpload'])) {
    $err = array();

    $file_name =  $_FILES['fileToUpload']['name'];
    $file_temp =  $_FILES['fileToUpload']['tmp_name'];
    $file_size =  $_FILES['fileToUpload']['size'];
    $file_extension = strtolower(end(explode('.', $file_name)));
    $valid_extension = array('jpeg', 'jpg', 'png');


    if (in_array($file_extension, $valid_extension) == false) {

        $err[] = 'File Extensions Not Valid upload jpeg,jpg,png file extensions';
    }

    if ($file_size > 2097152) {
        $err[] = 'File size must be 2MB or lower..';
    }

    if (empty($err) == true) {
        move_uploaded_file($file_temp, 'upload/' . $file_name);
    } else {
        print_r($err);
        die();
    }
}


$insert =  "INSERT INTO `post`(`title`, `description`, `category`, `post_date`, `author`, `post_img`) VALUES ('$post_title','$postdesc','$category','$date','$author','$file_name');";
$insert .= "UPDATE category SET post=post+1 WHERE category_id=$category";

if (mysqli_multi_query($con, $insert)) {
    header("location:{$hostname}/admin/post.php");
} else {
    echo "<script>alert('not inserted data')</script>";
}
