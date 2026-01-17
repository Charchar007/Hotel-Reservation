<?php
require_once "database/connection.php";
require_once "view/header.php";
?>
<nav class="navbar navbar-expand-lg bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Rooms</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Reservation</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="reservation.php">
                        <i class="fa fa-bell"></i></a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php
                        if(checkSession("username")){
                            echo getSession("username");
                        }else{
                            echo "Account";
                        }
                        ?>
                    </a>
                    <ul class="dropdown-menu">
                        <?php
                        if(checkSession("username")){
                            echo "<li><a class='dropdown-item ' href='logout.php'>Logout</a></li>";
                        }else{
                            echo "<li><a class='dropdown-item ' href='register.php'>Register</a></li>
                                  <li><a class='dropdown-item ' href='login.php'>Login</a></li>";
                        }
                        ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>


<?php
if(checkSession('username')){
$username = getSession("username");
echo $username;
$db=dbConnect();
$sql = "select user_id from users where username='$username'";
$result = mysqli_query($db,$sql);
while ($row=$result->fetch_assoc()){
    $user_id= $row['user_id'];
    $db=dbConnect();
    $sql="select * from reserve where user_id='$user_id' and active=1 ";
    $result=mysqli_query($db,$sql);
    while($row=$result->fetch_assoc()){

?>

<?php
echo $row['payment_date'];
        }
}
}
?>


<?php
require_once "view/footer.php";
?>



