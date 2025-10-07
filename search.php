<?php include 'header.php'; ?>
<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <!-- post-container -->
                <div class="post-container">
                    <?php
                    error_reporting(0);
                    $search = $_GET['search'];
                    ?>
                    <h2 class="page-heading text-uppercase"><?php echo $search ?></h2>
                    <?php
                    // error_reporting(0);
                    $limit = 3;
                    if (isset($_GET['page'])) {
                        $page = $_GET['page'];
                    } else {
                        $page = 1;
                    }
                    $startNum = ($page - 1) * $limit;
                    $sql = "SELECT * FROM post
                    LEFT JOIN category ON post.category= category.category_id
                    LEFT JOIN user ON post.author=user.user_id
                    WHERE  `description` LIKE '%$search%'
                    LIMIT $startNum,$limit";
                    $result = mysqli_query($con, $sql) or die("Query Failed..");
                    if (mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                    ?>
                            <div class="post-content">
                                <div class="row">
                                    <div class="col-md-4">
                                        <a class="post-img img-fluid " href="single.php?post_id=<?php echo $data['post_id'] ?>"><img src="admin/upload/<?php echo $data['post_img'] ?>" width="100%" height="100%" /></a>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="inner-content clearfix">
                                            <h3><a class="text-uppercase" href='single.php?post_id=<?php echo $data['post_id'] ?>'><?php echo $data['title'] ?></a></h3>
                                            <div class="post-information">
                                                <span>
                                                    <i class="fa fa-tags" aria-hidden="true"></i>
                                                    <a href='category.php?cat_id=<?php echo $data['category_id']; ?>'> <?php echo $data['category_name'] ?></a>
                                                </span>
                                                <span>
                                                    <i class="fa fa-user" aria-hidden="true"></i>
                                                    <a href='author.php?a_id=<?php echo $data['author'] ?>'><?php echo $data['username'] ?></a>
                                                </span>
                                                <span>
                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                    <?php echo $data['post_date'] ?>
                                                </span>
                                            </div>
                                            <p class="description">
                                                <?php echo substr($data['description'], 0, 100) . "..." ?>
                                            </p>
                                            <a class='read-more pull-right' href='single.php?post_id=<?php echo $data['post_id'] ?>'>read more</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo "Record not found";
                    }
                    ?>

                    <ul class='pagination admin-pagination'>
                        <?php
                        $sql  = "SELECT * FROM post WHERE `description` LIKE '%$search%' ";
                        $result1 = mysqli_query($con, $sql) or die("Query Failed..");
                        $row = mysqli_fetch_assoc($result1);

                        if ($page > 1) {
                            echo "<li><a href='index.php?search=$search&page=" . ($page - 1) . "'>Prev</a></li>";
                        }

                        if (mysqli_num_rows($result) > 0) {
                            $rowCount = mysqli_num_rows($result1);
                            $totalPage = ceil($rowCount / $limit);
                            for ($i = 1; $i <= $totalPage; $i++) {
                                if ($i == $page) {
                                    $active = "active";
                                } else {
                                    $active = "";
                                }
                                echo "<li class='$active'><a href='index.php?search=$search&page=$i'>$i</a></li>";
                            }
                        }
                        if ($totalPage > $page) {
                            echo "<li ><a href='index.php?search=$search&page=" . ($page + 1) . "'>Next</a></li>";
                        }
                        ?>
                        <!-- <li class="active"><a>1</a></li> -->
                    </ul>
                </div><!-- /post-container -->
            </div>
            <?php include 'sidebar.php'; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>