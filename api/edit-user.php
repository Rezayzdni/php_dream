<?php

require_once __DIR__ . '/../connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // simple/safe extraction (avoid relying on external valid() helper)
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $phone = isset($_POST['phoneNumber']) ? trim($_POST['phoneNumber']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    // basic validation
    if ($email === '' || $phone === '') {
        $msg = ['type' => 'err', 'text' => 'Email and phone number are required.'];
    } elseif (strlen($phone) != 11 || $phone[0] !== '0') {
        $msg = ['type' => 'err', 'text' => 'Phone number must be 11 digits and start with 0.'];
    } else {
        // handle optional file upload
        $dir_name = 'uploads/';
        if (!is_dir($dir_name)) mkdir($dir_name, 0755, true);

        // fetch current profile_url to possibly remove old file (procedural mysqli)
        $q_curr = "SELECT profile_url FROM `users` WHERE id=" . intval($user_id);
        $res_curr = mysqli_query($conn, $q_curr);
        $current_profile_url = null;
        if ($res_curr && mysqli_num_rows($res_curr) > 0) {
            $row_curr = mysqli_fetch_assoc($res_curr);
            $current_profile_url = $row_curr['profile_url'];
        }

        $target_file = $current_profile_url ?: ($dir_name . 'card1.png');
        $default_image = $dir_name . 'card1.png';

        if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['profile_img']['error'] !== UPLOAD_ERR_OK) {
                $msg = ['type' => 'err', 'text' => 'There was a problem with the uploaded file.'];
            } elseif (!is_uploaded_file($_FILES['profile_img']['tmp_name'])) {
                $msg = ['type' => 'err', 'text' => 'Invalid upload.'];
            } else {
                $originalName = basename($_FILES['profile_img']['name']);
                $type_file = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png'];

                if (!in_array($type_file, $allowed)) {
                    $msg = ['type' => 'err', 'text' => 'The photo format is not correct.'];
                } else {
                    $actual_image = getimagesize($_FILES['profile_img']['tmp_name']);
                    if ($actual_image === false) {
                        $msg = ['type' => 'err', 'text' => 'There is a problem with the requested image format.'];
                    } elseif ($_FILES['profile_img']['size'] > 500000) {
                        $msg = ['type' => 'err', 'text' => 'The desired photo is larger than 500 KB.'];
                    } else {
                        $newName = uniqid('profile_', true) . '.' . $type_file;
                        $candidatePath = $dir_name . $newName;
                        if (move_uploaded_file($_FILES['profile_img']['tmp_name'], '../' . $candidatePath)) {
                            $target_file = $candidatePath;
                            // optionally remove previous uploaded file if it wasn't the default
                            if ($current_profile_url && $current_profile_url !== $default_image && file_exists('../' . $current_profile_url)) {
                                @unlink('../' . $current_profile_url);
                            }
                        } else {

                            // don't block update for file move failure, keep current profile
                            // $target_file = $current_profile_url ?: $default_image;
                            $msg = ['type' => 'err', 'text' => 'Database error during update: ' . mysqli_error($conn)];
                            http_response_code(400);
                            echo json_encode($msg);
                            die();
                        }
                    }
                }
            }
        }

        if (!isset($msg)) {
            // perform update: email, phoneNumber, profile_url, set reg_date to current timestamp (procedural mysqli)
            $emailEsc = mysqli_real_escape_string($conn, $email);
            $phoneEsc = mysqli_real_escape_string($conn, $phone);
            $targetFileEsc = mysqli_real_escape_string($conn, $target_file);

            $sql = "UPDATE users SET email = '$emailEsc', phoneNumber = '$phoneEsc', profile_url = '$targetFileEsc', reg_date = CURRENT_TIMESTAMP WHERE id=" . intval($user_id);
            $res_update = mysqli_query($conn, $sql);
            if ($res_update) {
                $msg = ['type' => 'success', 'text' => 'Profile updated successfully.'];
                http_response_code(200);
            } else {
                $msg = ['type' => 'err', 'text' => 'Database error during update: ' . mysqli_error($conn)];
                http_response_code(400);
            }
            echo json_encode($msg);
            die();
        } else {
            http_response_code(400);
            echo json_encode($msg);
            die();
        }
    }
} else { // check request method
    http_response_code(405);
    echo json_encode([
        "message" => "Method Not Allowed",
        "status" => "error"
    ]);
    die();
}
