<?php
include "header.php";
include './config.php';

if ($_SESSION['role'] == '0') {
    header("location:{$hostname}/admin/post.php");
}

$cat_id = $_GET['cat_id'];
if (isset($_POST['update'])) {

    $catname = mysqli_real_escape_string($con, $_POST['cat_name']);

    $sql  = "UPDATE `category` SET `category_name`='$catname',`post`='0' WHERE `category_id`='$cat_id'";
    $result = mysqli_query($con, $sql) or die("Query Failed..");
    if ($result) {
        header("location:{$hostname}/admin/category.php");
    }
}

?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="adin-heading"> Update Category</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">

                <?php
                $select  = "SELECT * FROM category   WHERE category_id='$cat_id'  ";
                $result = mysqli_query($con, $select) or die("Query Failed..");
                if (mysqli_num_rows($result) > 0) {
                    while ($data = mysqli_fetch_assoc($result)) {

                ?>

                        <form action="" method="POST">

                            <div class="form-group">
                                <input type="hidden" name="cat_id" class="form-control" value="<?php echo $data['category_id'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Category Name</label>
                                <input type="text" name="cat_name" class="form-control" value="<?php echo $data['category_name'] ?>" required>
                            </div>
                            <input type="submit" name="update" class="btn btn-primary" value="Update" required />
                        </form>
                <?php
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>