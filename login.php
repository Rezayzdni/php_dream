<?php

require_once "connection.php";

if (isset($_GET["err"])) {
  $err = $_GET["err"];
}

if (isset($_GET["success"])) {
  $success = $_GET["success"];
}



?>


<?php
include "header.php";
?>


<div class="container mt-5">

  <h2 class="text-center">Login User</h2>
  <form method="POST" action="<?php echo htmlspecialchars('log.php') ?>" >
    <div class="row col-lg-8 mx-auto">




      <div class="form-group col-12 align-items-center mb-3">
        <label for="username" class="form-label" style="min-width: 120px;">Username</label>
        <input name="username" type="text" class="form-control" id="username" autocomplete="off" style="min-width: 300px;">

        <div id="userNameFeedbackEmpty" class="me-2 invalid-feedback">
          The username field must not be empty.
        </div>

        <div id="userNameFeedbackLess" class="me-2 invalid-feedback">
          The username must contain at least 3 characters.
        </div>


      </div>





      <div class="form-group col-12  align-items-center mb-3">
        <label for="password" class="form-label" style="min-width: 120px;">Password</label>
        <input type="password" name="password" class="form-control" id="password" autocomplete="off" style="min-width: 300px;">


        <div id="passWordFeedbackEmpty" class="me-2 invalid-feedback">
          The password field must not be empty.
        </div>
        <div id="passWordFeedbackLess" class="me-2 invalid-feedback">
          The password must contain at least 8 characters.
        </div>

      </div>


      <input type="submit" value="Login" class="btn btn-success col-auto me-4">
    </div>






    <?php if (isset($err)) : ?>
      <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
        <strong>Error!</strong> <?= $err ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if (isset($success)) : ?>
      <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
        <strong>Done!</strong> <?= $success ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" a></button>
      </div>
    <?php endif; ?>

</div>
</form>
</div>


<?php
include "footer.php";
?>