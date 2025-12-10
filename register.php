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


  <h2 class="text-center">Register User</h2>
  <form method="POST" action="<?php echo htmlspecialchars('reg.php') ?>" onsubmit="return validation()" enctype="multipart/form-data">

    <div class="row col-lg-8 mx-auto">

      <div class="align-items-center mb-3">
        <label for="userName" class="form-label" style="min-width: 120px;">username</label>
        <input name="userName" type="text" class="form-control" id="userName" autocomplete="off" style="min-width: 300px;">

        <div id="userNameFeedbackEmpty" class="me-2 invalid-feedback">
          Username must not be empty.
        </div>
        <div id="userNameFeedbackLess" class="me-2 invalid-feedback">
          Username must contain at least 6 characters.
        </div>

      </div>


      <div class="form-group col-12  align-items-center mb-3">
        <label for="email" class="form-label" style="min-width: 120px;">Email</label>
        <input type="text" name="email" class="form-control" id="email" autocomplete="off" style="min-width: 300px;">

        <div id="emailFeedbackEmpty" class="me-2 invalid-feedback">
          The email field must not be empty.
        </div>

      </div>


      <div class="form-group col-12  align-items-center mb-3">
        <label for="phoneNumber" class="form-label" style="min-width: 120px;">PhoneNumber</label>
        <input type="text" name="phoneNumber" class="form-control" id="phoneNumber" autocomplete="off" style="min-width: 300px;">

        <div id="phoneNumberFeedbackEmpty" class="me-2 invalid-feedback">
          The mobile phone field should not be empty.
        </div>
        <div id="phoneNumberFeedbackLength" class="me-2 invalid-feedback">
          The mobile phone number must contain 11 digits.
        </div>
        <div id="phoneNumberFeedbackStart" class="me-2 invalid-feedback">
          The mobile phone number must start with the number 0.
        </div>

      </div>


      <div class="form-group col-12  align-items-center mb-3">
        <label for="passWord" class="form-label" style="min-width: 120px;">Password</label>
        <input type="password" name="password" class="form-control" id="passWord" autocomplete="off" style="min-width: 300px;">


        <div id="passWordFeedbackEmpty" class="me-2 invalid-feedback">
          The password field must not be empty.
        </div>
        <div id="passWordFeedbackLess" class="me-2 invalid-feedback">
          The password must contain at least 8 characters.
        </div>

      </div>



      <div class="form-group col-12 align-items-center mb-3">
        <label for="fileInput" class="form-label" style="min-width: 120px;">Profile Picture : </label>
        <input type="file" id="fileInput" class="form-control" name="fileInput">

      </div>




      <input type="submit" value="Register" class="btn btn-success col-auto me-4">

      <?php if (isset($err)) : ?>
        <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
          <strong>Error!</strong> <?= $err ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if (isset($success)) : ?>
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
          <strong>Confirmed!</strong> <?= $success ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

    </div>
  </form>
</div>


<?php
include "footer.php";
?>