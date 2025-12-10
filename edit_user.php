<?php
require_once "connection.php";
session_start();

// Require login
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    die();
}

$user_id  = $_GET['id'] ?? null;

// fetch current user data for form

$q_select_user = "SELECT * FROM `users` WHERE id=$user_id";
$res_select_user = mysqli_query($conn, $q_select_user);

$user = mysqli_fetch_assoc($res_select_user);
if (!$user) {
    header('Location: dashboard.php');
    die();
}

include "header.php";
?>

<div class="container mt-5">
    <h2 class="text-center">Edit Profile</h2>

  

    <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" id="username" class="form-control" value="<?= htmlspecialchars($user['username'] ?? $username) ?>" disabled>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label for="phoneNumber" class="form-label">Phone Number</label>
        <input type="text" id="phoneNumber" name="phoneNumber" class="form-control" value="<?= htmlspecialchars($user['phoneNumber'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Current Profile Picture</label><br>

        <img id="profilePreview" src="<?= htmlspecialchars(string: $user['profile_url']) ?>" alt="profile" style="height:120px;object-fit:cover;border-radius:6px;">

    </div>

    <div class="mb-3">
        <label for="profile_img" class="form-label">Change Profile Picture</label>
        <input type="file" onchange="prevImg(event)" id="profile_img" name="profile_img" accept="image/*" class="form-control">
        <div class="form-text">JPEG/PNG, max 500KB. Leave empty to keep current picture.</div>
    </div>

    <button type="button" onclick="editUser(<?= $user_id ?>)" class="btn btn-primary">Save Changes</button>

</div>


<?php

include "footer.php";
?>