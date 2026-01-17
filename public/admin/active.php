<?php
require_once "../database/connection.php";
$room_id=$_GET['room_id'];
$active = $_GET['active'];
$db = dbConnect();
$sql = "update rooms set active='$active' where room_id='$room_id'";
$result = mysqli_query($db,$sql);
header("location:editroom.php");


