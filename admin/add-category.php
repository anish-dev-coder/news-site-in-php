<?php
include "header.php";

include './config.php';
if ($_SESSION['role'] == '0') {
    header("location:{$hostname}/admin/post.php");
}

if (isset($_POST['category'])) {

    $catname = mysqli_real_escape_string($con, $_POST['cat']);



    $select  = "SELECT * FROM category WHERE category_name='$catname' ";
    $result = mysqli_query($con, $select) or die("Query Failed..");
    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('name already exits... ')</script>";
    } else {
        $insert =  "INSERT INTO `category`(`category_name`,`post`) VALUES ('$catname','0')";
        if (mysqli_query($con, $insert)) {
            header("location:{$hostname}/admin/category.php");
        }
    }
}


?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Add New Category</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
                <!-- Form Start -->
                <form action="" method="POST" autocomplete="off">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="cat" class="form-control" placeholder="Category Name" required>
                    </div>
                    <input type="submit" name="category" class="btn btn-primary" value="Save" required />
                </form>
                <!-- /Form End -->
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>