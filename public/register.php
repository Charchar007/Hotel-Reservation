<?php
require_once "view/header.php";
require_once "database/check.php";
if(isset($_GET["submit"])){
$username =$_GET["username"];
$email =$_GET["email"];
$password =$_GET["password"];
$res = registerUser($username,$email,$password);
    $message ="";
    switch ($res){
        case "Register successful!":
            $message ="Register successful!";
            header("Location: login.php");
            break;

        case"Email already used!":
            $message ="Email already used!";
            break;

        case"Register fail!":
            $message ="Register fail!";
            break;

        case"Fail!":
            $message ="Authentication Fail!";
            break;

        default :
            break;

    }
    echo $message;
}
?>

<div class="mt-5 row d-flex  justify-content-center align-items-center h-75">
<div class="col-10 col-lg-8 col-xl-6">
<div class="card  shadow text-black" style="border-radius: 25px;">
<div class="card-body p-md-5">
<div class="row justify-content-center">
 <div class=" col-md-7 col-lg-8 col-xl-8 order-2 order-lg-1">
     <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Sign up</p>
<form class="mx-1 mx-md-4  form" action="register.php" method="get">
    <div class="d-flex flex-row align-items-center mb-4">
        <div  class="form-outline flex-fill mb-0">
            <label class="form-label" for="username">Username</label>
            <input type="text" name="username" id="username" class="form-control" />
        </div>
    </div>

    <div class="d-flex flex-row align-items-center mb-4">
        <div class="form-outline flex-fill mb-0">
            <label class="form-label" for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" />
        </div>
    </div>

    <div class="d-flex flex-row align-items-center mb-4">
        <div data-mdb-input-init class="form-outline flex-fill mb-0">
            <label class="form-label" for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" />
        </div>
    </div>

    <div class="d-flex mx-auto justify-content-end mx-4 mb-3 mb-lg-4">
        <button  type="submit" name="submit" class="btn btn-primary btn-lg">Register</button>
    </div>
</form>
</div>
</div>
</div>
</div>
</div>





