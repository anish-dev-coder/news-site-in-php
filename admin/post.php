<?php
include "header.php";
?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">All Posts</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-post.php">add post</a>
            </div>
            <div class="col-md-12 table-responsive">
                <table class="content-table">
                    <thead>
                        <th>S.No.</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Author</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </thead>
                    <tbody>

                        <?php
                        error_reporting(0);
                        $limit = 3;
                        if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                        } else {
                            $page = 1;
                        }
                        $startNum = ($page - 1) * $limit;
                        if ($_SESSION['role'] == '1') {
                            $sql  = "SELECT * FROM post  
                        LEFT JOIN category ON post.category= category.category_id  
                        LEFT JOIN user ON post.author=user.user_id  
                        ORDER BY post_id DESC LIMIT $startNum,$limit";
                        } else {
                            $sql  = "SELECT * FROM post  
                        LEFT JOIN category ON post.category= category.category_id  
                        LEFT JOIN user ON post.author=user.user_id  
                        WHERE post.author='{$_SESSION['user_id']}'
                        ORDER BY post_id DESC LIMIT $startNum,$limit";
                        }
                        $result = mysqli_query($con, $sql) or die("Query Failed..");
                        if (mysqli_num_rows($result) > 0) {
                            while ($data = mysqli_fetch_assoc($result)) {
                        ?>
                                <tr>
                                    <td class='id'><?php echo $data['post_id'] ?></td>
                                    <td><?php echo $data['title'] ?></td>
                                    <td><?php echo $data['category_name'] ?></td>
                                    <td><?php echo $data['post_date'] ?></td>
                                    <td><?php echo $data['username'] ?></td>
                                    <td class='edit'><a href='update-post.php?post_id=<?php echo $data['post_id'] ?>'><i class='fa fa-edit'></i></a></td>
                                    <td class='delete'><a href='delete-post.php?post_id=<?php echo $data['post_id'] ?>&cat_id=<?php echo $data['category_id'] ?>'><i class='fa fa-trash-o'></i></a></td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <ul class='pagination admin-pagination'>
                    <?php
                    if ($page > 1) {
                        echo "<li><a href='post.php?page=" . ($page - 1) . "'>Prev</a></li>";
                    }
                    $sql  = "SELECT * FROM post ORDER BY post_id DESC";
                    $result = mysqli_query($con, $sql) or die("Query Failed..");
                    if (mysqli_num_rows($result) > 0) {
                        $rowCount = mysqli_num_rows($result);
                        $totalPage = ceil($rowCount / $limit);
                        for ($i = 1; $i <= $totalPage; $i++) {
                            if ($i == $page) {
                                $active = "active";
                            } else {
                                $active = "";
                            }
                            echo "<li class='$active'><a href='post.php?page=$i'>$i</a></li>";
                        }
                    }
                    if ($totalPage > $page) {
                        echo "<li ><a href='post.php?page=" . ($page + 1) . "'>Next</a></li>";
                    }
                    ?>
                    <!-- <li class="active"><a>1</a></li> -->
                </ul>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>