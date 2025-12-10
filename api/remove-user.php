<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    die();
}

$id_user = $_POST['id'];
require_once '../connection.php';
$dir_name = 'uploads/';
$default_image = $dir_name . 'card1.png';
$q_select_user = "SELECT profile_url FROM `users` WHERE id = $id_user";
$res_select = mysqli_query($conn, $q_select_user);
if ($res_select && mysqli_num_rows($res_select) > 0) {
    $user = mysqli_fetch_assoc($res_select);
    $profile_url = $user['profile_url'];
    // var_dump($profile_url);
    // var_dump($default_image);
    if ($profile_url && file_exists('../' . $profile_url) && $profile_url !== $default_image) {
        unlink('../' . $profile_url);
    }
}
$q_delete_user = "DELETE FROM `users` WHERE id = $id_user";
$res = mysqli_query($conn, $q_delete_user);

if ($res && mysqli_affected_rows($conn) > 0) {
    http_response_code(200);
    echo json_encode([
        "message" => "user deleted successfuly",
        "status" => "success"
    ]);
    die();
} else {
    http_response_code(500);
    echo json_encode([
        "message" => "Error delete user",
        "status" => "error"
    ]);
    die();
}
