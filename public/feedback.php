<?php
require_once "view/header.php";
require_once "view/nav.php";
?>
<?php
if(isset($_POST['send'])){

    $user_id = $_POST['user_id'];
    $email = $_POST['email'];
    $messages = $_POST['messages'];
    $username = getSession('username');
    $db = dbConnect();
    $sql ="select user_id from users where username='$username'";
    $result=mysqli_query($db,$sql);
    while($row=$result->fetch_assoc()){
        $user_id = $row['user_id'];
        $feedback_sql= "insert into feedback(user_id,email,messages) values ('$user_id','$email','$messages')";
        $feedback_result= mysqli_query($db,$feedback_sql);
        if($feedback_result){
            echo "<div class='alert alert-success alert-dismissible fade show' role='alert' id='myAlert'>
                      <strong>Send Successfully!</strong> 
                      <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                      </div>";
        }
    }
}

?>
<div class="container mt-5">
<div class="row">
    <div class="col-md-6 offset-md-3">
    <div class="card">
        <h5 class="card-header">Feedback</h5>
        <div class="card-body">
            <?php
            $db=dbConnect();
            $username = getSession('username');
            $sql="select * from users where username='$username'";
            $result = mysqli_query($db,$sql);
            foreach($result as $row){

            ?>
            <form class="form-control" action="feedback.php" method="post" enctype="multipart/form-data">
            <div class="mt-3">
                <label for="user_id" class="form-label">Username</label>
                <input type="text" name="user_id" class="form-control" id="user_id" value="<?php echo $row['username']?>">
            </div>
            <div class="mt-3">
                <label for="email" class="">Email address</label>
                <input type="email" name="email" class="form-control" id="email" value="<?php echo $row['email']?>">
            </div>
            <div class="mt-3">
                <label for="messages" class="form-label">Messages</label>
                <textarea class="form-control" name="messages" id="messages" rows="3"></textarea>
            </div>
                <div class="form-group mt-3">
                    <div class="d-flex justify-content-end mt-1">
                        <button type="submit" name="send" class="ms-2 btn btn-primary">Send</button>
                    </div>
                </div>
            </form>
            <?php
            }
            ?>
        </div>
    </div>
    </div>
</div>
</div>
<?php
require_once "view/footer.php";
?>

