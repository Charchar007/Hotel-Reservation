<?php
if(isset($_POST['submit'])){
    $filename = $_FILES['image']['name'];
    echo $filename;
}
?>

<form action="hello.php" method="post" enctype="multipart/form-data">
    <input type="file" name="image">
    <input type="submit" name="submit">
</form>
