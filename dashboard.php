<?php
include "header.php";
require_once("connection.php");
if (isset($_SESSION["role"])) {
  $user_id = $_SESSION["user_id"];
  if ($_SESSION["role"] == 'user') {
    $q_select_users = "SELECT * FROM `users` WHERE id=$user_id";
  } else {
    $q_select_users = "SELECT * FROM `users`";
  }
  $result_users = mysqli_query($conn, $q_select_users);
} else {
  header("Location: login.php");
  die();
}
?>




<div class="row p-3">
  <div class="col-12">
    <h1 class="mt-4 text-center">Dashboard</h1>
    <table class="table mt-5">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">username</th>
          <th scope="col">email</th>
          <th scope="col">phone number</th>
          <th scope="col">profile picture</th>
          <th scope="col">data registered</th>
          <th scope="col">role</th>
          <th scope="col">action to make</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row_users = mysqli_fetch_assoc($result_users)) : ?>
          <tr>
            <td><?= $row_users["id"] ?></td>
            <td><?= $row_users["username"] ?></td>
            <td><?= $row_users["email"] ?></td>
            <td><?= $row_users["phoneNumber"] ?></td>
            <td><img src="<?= $row_users["profile_url"] ?>" width="100px" height="100px" class="rounded-circle"></td>
            <td class="reg-date"><?= $row_users["reg_date"] ?></td>
            <td><?= $row_users["role"] ?></td>
            <td>
              <?php if ($row_users["role"] != 'admin' || $user_id == $row_users["id"]) : ?>
                <a href="edit_user.php?id=<?= $row_users["id"] ?>" class="btn btn-warning btn-sm">edit</a>
              <?php endif; ?>

              <?php if ($_SESSION["role"] == 'admin' && $row_users["role"] != 'admin') : ?>
                <button
                  class="btn btn-primary btn-sm"
                  onclick='showModalMakeAdmin(event, <?= $row_users["id"] ?>, <?= json_encode($row_users["username"]); ?>)'>
                  Make this user admin
                </button>
                <button
                  class="btn btn-danger btn-sm"
                  onclick='showModalRemoveUser(event, <?= $row_users["id"] ?>, <?= json_encode($row_users["username"]); ?>)'>
                  Delete
                </button>
              <?php endif; ?>
            </td>
          </tr>



        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</div>
<!--cards end-->






<?php
include "footer.php";
?>