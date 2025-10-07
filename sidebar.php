<div id="sidebar" class="col-md-4">
    <!-- search box -->
    <div class="search-box-container">
        <h4>Search</h4>
        <form class="search-post" action="search.php" method="GET">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search .....">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-danger">Search</button>
                </span>
            </div>
        </form>
    </div>
    <!-- /search box -->
    <!-- recent posts box -->
    <div class="recent-post-container">
        <h4>Recent Posts</h4>
        <?php
        error_reporting(0);
        $limit = 3;
        $sql = "SELECT * FROM post
          LEFT JOIN category ON post.category= category.category_id
         ORDER BY post_id DESC LIMIT $limit";
        $result = mysqli_query($con, $sql) or die("Query Failed..");
        if (mysqli_num_rows($result) > 0) {
            while ($data = mysqli_fetch_assoc($result)) {
        ?>

                <div class="recent-post">
                    <a class="post-img" href="">
                        <img src="admin/upload/<?php echo $data['post_img'] ?>" />
                    </a>
                    <div class="post-content">
                        <h5><a class="text-uppercase" href='single.php?post_id=<?php echo $data['post_id'] ?>'><?php echo $data['title'] ?></a></h5>

                        <span>
                            <i class="fa fa-tags" aria-hidden="true"></i>
                            <a href='category.php?cat_id=<?php echo $data['category_id'] ?>'> <?php echo $data['category_name'] ?></a>

                        </span>
                        <span>
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                            <?php echo $data['post_date'] ?>
                        </span>
                        <a class='read-more pull-right' href='single.php?post_id=<?php echo $data['post_id'] ?>'>read more</a>
                    </div>
                </div>
        <?php }
        } ?>
    </div>
    <!-- /recent posts box -->
</div>