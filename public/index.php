<?php
require_once "view/header.php";
require_once "view/nav.php";
require_once "view/footer.php";
?>

<form method="post" action="">
    <input type="submit" name="checkSession" value="Check Session">
</form>
<?php
if (isset($_POST['checkSession'])) {
    // Check if a session variable 'user' exists
    if (isset($_SESSION['username'])) {
        echo "<script>alert()</script>";
        header('location:login.php');
    } else {
        echo "Session is not active or the 'user' session variable is not set.";
    }
}
?>

