<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = valid($_POST["userName"]);
    $password = valid(val: $_POST["password"]);
    $phone = valid($_POST["phoneNumber"]);
    $email = valid($_POST["email"]);
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    if (empty($username)) {
        header("Location: register.php?err=username is empty");
    }

    require_once("connection.php");
    $user_exist = "SELECT `username` FROM `users` WHERE username='$username'";
    $result = mysqli_query($conn, $user_exist);
    if (mysqli_num_rows($result) > 0) {
        header("Location: register.php?err= The selected username is duplicate.");
        die();
    }
    $dir_name = "uploads/";
    $default_image = $dir_name . "card1.png";
    if (isset($_FILES['fileInput']) && $_FILES['fileInput']['error'] !== UPLOAD_ERR_NO_FILE) {
        $target_file = $dir_name . basename($_FILES["fileInput"]["name"]);
        $type_file = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $actual_image = getimagesize($_FILES["fileInput"]["tmp_name"]);
        if (!$actual_image) {

            header("Location: register.php?err= There is a problem with the requested image format.");
            die();
        }
        if ($_FILES["fileInput"]["size"] > 500000) {

            header("Location: register.php?err= The desired photo is larger than 500 KB.");
            die();
        }
        if ($type_file != "jpg" && $type_file != "jpeg" && $type_file != "png") {

            header("Location: register.php?err= The photo format is not correct.");
            die();
        }
        if (file_exists($target_file)) {

            header("Location: register.php?err= The photo is duplicated.");
            die();
        }
        if (move_uploaded_file($_FILES["fileInput"]["tmp_name"], $target_file)) {
            require_once("connection.php");
            $q_user_insert = "INSERT INTO `users`(`username`, `email`, `phoneNumber`, `password`, `profile_url`, `role`) VALUES ('$username','$email','$phone','$password_hash','$target_file','user')";
            if (mysqli_query($conn, $q_user_insert)) {
                mysqli_close($conn);
                header("Location: register.php?success=Registration was successful.");
                die();
            } else {
                mysqli_close($conn);
                header("Location: register.php?err=Error in recording information in the database");
            }
            mysqli_close($conn);
        } else {
            header("Location: register.php?err= There was a problem uploading the file! ");
            die();
        }
    } else {
        $target_file = $default_image;
        require_once("connection.php");
        $q_user_insert = "INSERT INTO `users`(`username`, `email`, `phoneNumber`, `password`, `profile_url`, `role`) VALUES ('$username','$email','$phone','$password_hash','$target_file','user')";
        if (mysqli_query($conn, $q_user_insert)) {
            mysqli_close($conn);
            header("Location: login.php?success=Registration was successful.");
            die();
        } else {
            mysqli_close($conn);
            header("Location: register.php?err=Error in recording information in the database");
        }
        mysqli_close($conn);
    }
} else {
    header("Location: register.php");
    die();
}



function valid($val)
{
    $val = htmlspecialchars($val);
    $val = trim($val);
    $val = stripslashes($val);
    return $val;
}
