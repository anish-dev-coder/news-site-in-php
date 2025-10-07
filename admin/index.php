<?php
include './config.php';
error_reporting(0);
session_start();
if ($_SESSION['username']) {
    header("location:{$hostname}/admin/post.php");
}
?>


<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ADMIN | Login</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css" />
    <link rel="stylesheet" href="font/font-awesome-4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div id="wrapper-admin" class="body-content">
        <div class="container">
            <div class="row">
                <div class="col-md-offset-4 col-md-4">
                    <img class="logo" src="images/news.jpg">
                    <h3 class="heading">Admin</h3>
                    <!-- Form Start -->
                    <form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="" required>
                        </div>
                        <input type="submit" name="login" class="btn btn-primary" value="login" />
                    </form>

                    <?php
                    include './config.php';
                    if (isset($_POST['login'])) {
                        $user = mysqli_real_escape_string($con, $_POST['username']);
                        $password = mysqli_real_escape_string($con, md5($_POST['password']));
                        $sql  = "SELECT * FROM user WHERE `username`='$user' AND `password`='$password'";
                        $result = mysqli_query($con, $sql) or die("Query Failed..");
                        if (mysqli_num_rows($result) > 0) {
                            $data = mysqli_fetch_assoc($result);
                            session_start();
                            $_SESSION['username'] = $data['username'];
                            $_SESSION['user_id'] = $data['user_id'];
                            $_SESSION['role'] = $data['role'];
                            header("location:{$hostname}/admin/post.php");
                        } else {
                            echo "<script>alert('login failed...')</script/>";
                        }
                    }
                    ?>
                    <!-- /Form  End -->
                </div>
            </div>
        </div>
    </div>
</body>

</html>