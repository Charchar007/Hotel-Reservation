<?php
require_once "../database/connection.php";
if(isset($_GET['id'])){
   $userid = $_GET['id'];
   deleteUser($userid);
}
header("location:usertable.php");
exit;
?>

