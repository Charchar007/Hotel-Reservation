<?php
require_once "view/adminheader.php";
require_once "view/adminsidebar.php";
?>


                    <?php
                    $db = dbConnect();
                    $sql = "select users.username,feedback.* from feedback inner join users on users.user_id= feedback.user_id " ;
                    $result = mysqli_query($db, $sql);
                    if(!empty(mysqli_num_rows($result))){
                    while($row=$result->fetch_assoc()){
                        ?>
<div class="card shadow mt-3">
    <div class="card-header">
        Admin Table
    </div>
    <div class="card-body">
        <div class="container-fluid ">
            <div class="text-center">
                <table class="table table-bordered mt-3 ">
                    <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">Messages</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $row['feedback_id'] ?>.</td>
                            <td><?php echo $row['username'] ?></td>
                            <td><?php echo $row['email'] ?></td>
                            <td><?php echo $row['messages'] ?></td>
                        </tr>
                        <?php
                    }
                    }else{
                        echo "<div class='container mt-5'>
                              <div class='row'>
                              <div class='col-md-6 offset-md-3>
                              <div class='card text-center'>
                              <div class='card-body'>
                              <h5 class='card-title'>Special title treatment</h5>
                               </div>
                               </div>
                              </div>
                              </div></div>";?>
                    </tbody>
                </table>
            </div>
                        <?php
                    }
                    ?>


            <?php
            require_once "view/adminfooter.php";?>


