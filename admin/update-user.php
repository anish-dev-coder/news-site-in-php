<?php
include "header.php";
include './config.php';

if ($_SESSION['role'] == '0') {
    header("location:{$hostname}/admin/post.php");
}

$user_id = $_GET['user_id'];

if (isset($_POST['update'])) {

    $fname = mysqli_real_escape_string($con, $_POST['f_name']);
    $lname = mysqli_real_escape_string($con, $_POST['l_name']);
    $user = mysqli_real_escape_string($con, $_POST['username']);
    $role = mysqli_real_escape_string($con, $_POST['role']);


    $sql  = "UPDATE `user` SET `first_name`='$fname',`last_name`='$lname',`username`='$user',`role`='$role' WHERE `user_id`='$user_id'";
    $result = mysqli_query($con, $sql) or die("Query Failed..");
    if ($result) {
        header("location:{$hostname}/admin/users.php");
    }
}




?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Modify User Details</h1>
            </div>
            <div class="col-md-offset-4 col-md-4">
                <!-- Form Start -->

                <?php
                $sql  = "SELECT * FROM user  WHERE user_id=$user_id";
                $result = mysqli_query($con, $sql) or die("Query Failed..");
                if (mysqli_num_rows($result) > 0) {
                    while ($data = mysqli_fetch_assoc($result)) {

                ?>
                        <form action="" method="POST">

                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="f_name" class="form-control" value="<?php echo $data['first_name']  ?>" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="l_name" class="form-control" value="<?php echo $data['last_name']  ?>" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label>User Name</label>
                                <input type="text" name="username" class="form-control" value="<?php echo $data['username']  ?>" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label>User Role</label>
                                <select class="form-control" name="role" value="<?php echo $row['role']; ?>">
                                    <?php
                                    if ($data['role'] == 1) {
                                        echo "<option value='0'>User</option>
                                    <option value='1' selected>Admin</option>";
                                    } else {
                                        echo "<option value='0' selected>User</option>
                                    <option value='1' >Admin</option>";
                                    } ?>


                                </select>
                            </div>
                            <input type="submit" name="update" class="btn btn-primary" value="Update" required />
                        </form>
                <?php
                    }
                }
                ?>
                <!-- /Form -->
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>