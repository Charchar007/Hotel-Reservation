<?php
require_once "../database/connection.php";
$reserve_id=$_GET['reserve_id'];
$active = $_GET['active'];
$db = dbConnect();
$sql = "update reserve set active='$active' where reserve_id='$reserve_id'";
$result = mysqli_query($db,$sql);
header("location:editreservation.php");