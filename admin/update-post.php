<?php
include 'header.php';
include './config.php';
$post_id = $_GET['post_id'];
if (isset($_POST['submit'])) {

    $old_cat_id = $_POST['old_category'];

    $post_title = mysqli_real_escape_string($con, $_POST['post_title']);
    $postdesc = mysqli_real_escape_string($con, $_POST['postdesc']);
    $category = mysqli_real_escape_string($con, $_POST['category']);
    $date  = date("d M, Y");
    $author =  $_SESSION['user_id'];
    $err = array();

    //   image login 
    if (empty($_FILES['new-image']['name'])) {
        $file_name =  $_POST['old_image'];
    } else {
        $file_name =  $_FILES['new-image']['name'];
        $file_temp =  $_FILES['new-image']['tmp_name'];
        $file_size =  $_FILES['new-image']['size'];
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


    $update =  "UPDATE `post` SET `title`='$post_title',`description`='$postdesc',`category`='$category',`post_date`='$date',`author`='$author',`post_img`='$file_name' WHERE  post_id='$post_id';";
    if ($old_cat_id != $category) {
        $update .= "UPDATE category SET post=post-1 WHERE category_id=$old_cat_id;";
        $update .= "UPDATE category SET post=post+1 WHERE category_id=$category";
    }

    if (mysqli_multi_query($con, $update)) {
        header("location:{$hostname}/admin/post.php");
    } else {
        echo "<script>alert('data not updared..')</script>";
    }
}
?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Update Post</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
                <!-- Form for show edit-->
                <?php
                $select  = "SELECT * FROM post
                LEFT JOIN user ON  post.author=user.user_id
                LEFT JOIN category ON  post.category=category.category_id
                  WHERE post_id='$post_id'";
                $result = mysqli_query($con, $select) or die("Query Failed..");
                if (mysqli_num_rows($result) > 0) {
                    while ($data = mysqli_fetch_assoc($result)) {
                ?>
                        <form method="POST" enctype="multipart/form-data" autocomplete="off">
                            <div class="form-group">
                                <label for="exampleInputTile">Title</label>
                                <input type="text" name="post_title" class="form-control" id="exampleInputUsername" value="<?php echo $data['title']; ?>">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1"> Description</label>
                                <textarea name="postdesc" class="form-control" required rows="5"> <?php echo $data['description']; ?>
                </textarea>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputCategory">Category</label>
                                <select class="form-control" name="category">
                                    <option disabled> Select Category</option>
                                    <?php
                                    include './config.php';
                                    $sql  = "SELECT * FROM category ";
                                    $result = mysqli_query($con, $sql) or die("Query Failed..");
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($val = mysqli_fetch_assoc($result)) {
                                            if ($data['category'] == $val['category_id']) {
                                                $selected = 'selected';
                                            } else {
                                                $selected = '';
                                            }

                                            echo "<option $selected value='{$val['category_id']}'>{$val['category_name']} </option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <input type="hidden" name="old_category" value="<?php echo $data['category_id']; ?>">
                            <div class="form-group">
                                <label for="">Post image</label>
                                <input type="file" name="new-image">
                                <img src="upload/<?php echo $data['post_img']; ?>" height="150px">
                                <input type="hidden" name="old_image" value="<?php echo $data['post_img']; ?>">

                            </div>
                            <input type="submit" name="submit" class="btn btn-primary" value="Update" />
                        </form>
                <?php
                    }
                } else {
                    echo "Record not found..";
                }
                ?>
                <!-- Form End -->
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>