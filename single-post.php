<?php
require_once 'connection.php';

// Validate id param
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: blog.php');
    exit;
}

$postId = (int) $_GET['id'];


// Fetch the post (procedural mysqli)
$q = "SELECT id, userId, title, body, post_date FROM posts WHERE id = $postId LIMIT 1";
$result = mysqli_query($conn, $q);
if (!$result || mysqli_num_rows($result) == 0) {
    include 'header.php';
?>
    <div class="container mt-4">
        <div class="alert alert-warning">Post not found.</div>
        <a href="blog.php" class="btn btn-secondary">Back to posts</a>
    </div>
<?php
    include 'footer.php';
    mysqli_close($conn);
    exit;
}

$post = mysqli_fetch_assoc($result);

include 'header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h1><?= htmlspecialchars($post['title']) ?></h1>
            <p class="text-muted">Author ID: <?= $post['userId'] !== null ? (int)$post['userId'] : 'Unknown' ?> &middot; &middot; <?= htmlspecialchars($post['post_date']) ?></p>

            <div class="col-lg-3 mt-5">
                <h3 class="text-center bg-primary text-white" style="border-radius: 5px;">Post ID: <?= $post["id"] ?></h2>
                    <div class="card my-3">
                        <a href="single-post.php?id=<?= $post["id"] ?>" class="text-decoration-none text-dark">
                            <img src="assets/images/service.jpg" class="card-img-top" alt="<?= $post["title"] ?>" id="img-card-blog">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title"><?= $post["title"] ?></h5>
                            <a href="single-post.php?id=<?= $post["id"] ?>" class="text-decoration-none text-dark">
                                <h5 class="card-title"><?= $post["body"] ?></h5>
                            </a>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
mysqli_close($conn);
