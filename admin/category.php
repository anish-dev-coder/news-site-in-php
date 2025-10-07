<?php include "header.php";
error_reporting(0);
// session_start();
if ($_SESSION['role'] == '0') {
    header("location:{$hostname}/admin/post.php");
}
?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">All Categories</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-category.php">add category</a>
            </div>
            <div class="col-md-12">
                <table class="content-table">
                    <thead>
                        <th>S.No.</th>
                        <th>Category Name</th>
                        <th>No. of Posts</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </thead>
                    <tbody>
                        <?php
                        include './config.php';
                        $limit = 3;
                        if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                        } else {
                            $page = 1;
                        }

                        $startNum = ($page - 1) * $limit;

                        $sql  = "SELECT * FROM category ORDER BY category_id DESC LIMIT $startNum,$limit  ";
                        $result = mysqli_query($con, $sql) or die("Query Failed..");
                        if (mysqli_num_rows($result) > 0) {
                            while ($data = mysqli_fetch_assoc($result)) {
                        ?>
                                <tr>
                                    <td class='id'><?php echo $data['category_id'] ?></td>
                                    <td><?php echo $data['category_name'] ?> </td>
                                    <td><?php echo $data['post'] ?></td>
                                    <td class='edit'><a href='update-category.php?cat_id=<?php echo $data['category_id'] ?>'><i class='fa fa-edit'></i></a></td>
                                    <td class='delete'><a href='delete-category.php?cat_id=<?php echo $data['category_id'] ?>'><i class='fa fa-trash-o'></i></a></td>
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
                        echo "<li><a href='category.php?page=" . ($page - 1) . "'>Prev</a></li>";
                    }
                    $sql  = "SELECT * FROM category ORDER BY category_id DESC";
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
                            echo "<li class='$active'><a href='category.php?page=$i'>$i</a></li>";
                        }
                    }
                    if ($totalPage > $page) {
                        echo "<li ><a href='category.php?page=" . ($page + 1) . "'>Next</a></li>";
                    }
                    ?>
                    <!-- <li class="active"><a>1</a></li> -->
                </ul>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>