<?php

$servername = "localhost";
$DB_username = "root";
$DB_password = "";
$DB_name = "dream_shop";


$conn = mysqli_connect($servername, $DB_username, $DB_password, $DB_name);

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
