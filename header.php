<?php
include './admin/config.php';
$filename =  basename($_SERVER['PHP_SELF']);

switch ($filename) {
    case 'single.php':
        $post_id = $_GET['post_id'];
        $sql = "SELECT * FROM post WHERE post_id=$post_id";
        $result = mysqli_query($con, $sql) or die("Query Failed..");
        if (mysqli_num_rows($result) > 0) {
            while ($data = mysqli_fetch_assoc($result)) {
                $name  = $data['title'];
            }
        }
        break;
    case 'category.php':
        $cat_id = $_GET['cat_id'];
        $sql = "SELECT * FROM category WHERE category_id=$cat_id";
        $result = mysqli_query($con, $sql) or die("Query Failed..");
        if (mysqli_num_rows($result) > 0) {
            while ($data = mysqli_fetch_assoc($result)) {
                $name  = $data['category_name'];
            }
        }
        break;
    case 'search.php':
        $name = $_GET['search'];;
        break;

    case 'author.php':
        $a_id = $_GET['a_id'];
        $sql = "SELECT * FROM post
                    LEFT JOIN user ON post.author=user.user_id
                    WHERE author=$a_id";
        $result = mysqli_query($con, $sql) or die("Query Failed..");
        if (mysqli_num_rows($result) > 0) {
            while ($data = mysqli_fetch_assoc($result)) {
                $name =  $data['username'];
            }
        }
        break;
    default:
        $name = "News Website";
        break;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title><?php echo $name ?></title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="css/font-awesome.css">
    <!-- Custom stlylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- HEADER -->
    <div id="header">
        <!-- container -->
        <div class="container">
            <!-- row -->
            <div class="row">
                <!-- LOGO -->
                <div class=" col-md-offset-4 col-md-4">
                    <a href="index.php" id="logo"><img src="images/news.jpg"></a>
                </div>
                <!-- /LOGO -->
            </div>
        </div>
    </div>
    <!-- /HEADER -->
    <!-- Menu Bar -->
    <div id="menu-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <ul class='menu'>
                        <li><a class="<?php echo $active ?>" href="index.php">All</a></li>

                        <?php
                        include './admin/config.php';
                        $active = "";
                        if (isset($_GET['cat_id'])) {
                            $cat_id = $_GET['cat_id'];
                        }
                        $sql = "SELECT * FROM category WHERE post > 0 ";
                        $result = mysqli_query($con, $sql) or die("Query Failed..");
                        if (mysqli_num_rows($result) > 0) {
                            while ($data = mysqli_fetch_assoc($result)) {

                                if (isset($_GET['cat_id'])) {
                                    if ($data['category_id'] == $cat_id) {
                                        $active = "active";
                                    } else {
                                        $active = "";
                                    }
                                }

                        ?>
                                <li><a class="<?php echo $active ?>" href=' category.php?cat_id=<?php echo $data['category_id']; ?>'><?php echo $data['category_name'] ?></a></li>
                        <?php
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /Menu Bar -->