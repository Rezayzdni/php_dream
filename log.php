<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = valid($_POST["username"]);
    $password = valid($_POST["password"]);

    require_once("connection.php");
    $q_select_user = "SELECT * FROM `users` WHERE username='$username'";
    $result = mysqli_query($conn, $q_select_user);
    if (mysqli_num_rows($result) > 0) {
        $user_res = mysqli_fetch_assoc($result);
        if (password_verify($password, $user_res["password"])) {
            $_SESSION["user_id"] = $user_res["id"];
            $_SESSION["username"] = $user_res["username"];
            $_SESSION["role"] = $user_res["role"];
            header("Location: index.php");
        } else {
            header("Location: login.php?err=The entered password is incorrect. ");
            die();
        }
    } else {
        header("Location: login.php?err=The entered username does not exist.  ");
        die();
    }
} else {
    header("Location: login.php");
    die();
}


function valid($val)
{
    $val = htmlspecialchars($val);
    $val = trim($val);
    $val = stripslashes($val);
    return $val;
}
