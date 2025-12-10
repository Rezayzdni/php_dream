<?php
include("header.php");
require_once("connection.php");

$per_page = 12;

$curr_page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;

$q_count = "SELECT COUNT(id) as total FROM posts";
$res_total = mysqli_query($conn, $q_count);
$total_arr = mysqli_fetch_array($res_total);
$total_record = $total_arr["total"];

$total_page = ceil($total_record / $per_page);

if (isset($_GET["page"])) {
    $offset = ($_GET["page"] - 1) * $per_page;
} else {
    $offset = 0;
}


$q_select_post = "SELECT * FROM posts ORDER BY id ASC LIMIT $per_page OFFSET $offset";
$res = mysqli_query($conn, $q_select_post);

?>

<div class="container my-5">

    <div class="row">
        <h2 class="bg-success text-white text-center" style="border-radius: 5px;">Posts of blog</h2>
        <?php while ($item = mysqli_fetch_assoc($res)) : ?>
            <div class="col-lg-3 mt-5">
                <h3 class="text-center bg-primary text-white" style="border-radius: 5px;">Post ID: <?= $item["id"] ?></h2>
                    <div class="card my-3">
                        <a href="single-post.php?id=<?= $item["id"] ?>" class="text-decoration-none text-dark">
                            <img src="assets/images/service.jpg" class="card-img-top" alt="<?= $item["title"] ?>" id="img-card-blog">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title"><?= $item["title"] ?></h5>
                            <a href="single-post.php?id=<?= $item["id"] ?>" class="text-decoration-none text-dark">
                                <h5 class="card-title"><?= $item["body"] ?></h5>
                            </a>
                        </div>
                    </div>
            </div>
        <?php endwhile; ?>
    </div>

    <nav>
        <ul class="pagination  justify-content-center">
            <li class="page-item <?= $curr_page == 1 ? "disabled" : "" ?>"><a class="page-link" href="blog.php?page=<?= $curr_page - 1 ?>">Previous</a></li>
            <?php for ($i = 1; $i <= $total_page; $i++) {

            ?>
                <li class="page-item <?= $i == $curr_page ? "active" : "" ?>"><a class="page-link" href="blog.php?page=<?= $i ?>"><?= $i ?></a></li>
            <?php } ?>
            <li class="page-item <?= $curr_page == $total_page ? "disabled" : "" ?>"><a class="page-link" href="blog.php?page=<?= $curr_page + 1 ?>">Next</a></li>
        </ul>
    </nav>
</div>


<?php
include "footer.php";
?>