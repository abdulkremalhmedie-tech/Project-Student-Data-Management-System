<?php
session_start();
if (!isset($_SESSION['u_name']) && !isset($_SESSION['u_pass'])) { // اذا كان لم يسجل دخول ويحاول المساس بصفحات اخرى
  header("location: login.php"); // انقله لصفحة ٤٠٤
   exit(); // ولاتسمح له بذلك
}
if (isset($_SESSION['u_id'])) { // اذا كان مسجل دخول بالجلسة u_id
  session_destroy(); // انه اتصال الجلسة
  header("location: login.php"); // وانقله لصفحة اخرى
}

?>