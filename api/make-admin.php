<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    die();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Not authorized']);
    die();
}

if (!isset($_POST['id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing user id']);
    die();
}

$id_user = intval($_POST['id']);

require_once '../connection.php';


$sql = "UPDATE `users` SET `role` = 'admin' WHERE id = $id_user";
$res = mysqli_query($conn, $sql);
if ($res === false) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database update failed', 'error' => mysqli_error($conn)]);
    mysqli_close($conn);
    exit();
}
$affected = mysqli_affected_rows($conn);
mysqli_close($conn);

if ($affected > 0) {
    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'User promoted to admin']);
} else {
    http_response_code(200);
    echo json_encode(['status' => 'error', 'message' => 'No changes made or user not found']);
}
