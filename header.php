<?php
session_start();

?>

<script>
    // Use a simple boolean flag JS can read.
    // It will be `true` when the user is logged in (server-side session contains username).
    window.isLoggedIn = <?= isset($_SESSION['username']) ? 'true' : 'false' ?>;
    // optional: expose username if needed
    window.currentUsername = <?= isset($_SESSION['username']) ? json_encode($_SESSION['username']) : 'null' ?>;
</script>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/all.min.css">
    <title>Document</title>
</head>

<body>
    <header class="container-fluid position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100" id="pattern-header"></div>
        <nav class="navbar navbar-expand-lg" data-bs-theme="dark">
            <div class="container">
                <button class="navbar-toggler order-1 order-lg-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse order-3 order-lg-1" id="navbarSupportedContent">
                    <ul class="navbar-nav mb-2 mb-lg-0 pe-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="blog.php">Blog</a>
                        </li>

                        <?php if (!isset($_SESSION["username"])) : ?>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="register.php">Register</a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="<?= isset($_SESSION["username"]) ? 'dashboard.php' : 'login.php' ?> ">
                                <?= isset($_SESSION["username"]) ? $_SESSION["username"] : "Login" ?>
                            </a>
                        </li>

                        <?php if (isset($_SESSION["username"])) : ?>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="logout.php" onclick="localStorage.removeItem('cartItems')" style="color:yellow;">Logout</a>
                            </li>
                        <?php endif; ?>



                        <li class="nav-item">
                            <a class="nav-link active position-relative" href="cart.php">
                                <span class="badge bg-danger text-white position-absolute top-0 end-0" id="count-cart"></span>
                                <i class="fa-solid fa-cart-shopping mt-2"></i>
                            </a>
                        </li>


                    </ul>

                </div>
                <a class="navbar-brand order-2" href="index.php">
                    <img src="assets/images/logo.png">
                </a>
            </div>
        </nav>

    </header>