<?php
require_once "view/adminheader.php";
require_once "view/adminsidebar.php";
?>
<div class="card shadow mt-3">
    <div class="card-header">
        User Table
    </div>
    <div class="card-body">
        <div class="container-fluid   ">
            <div class="text-center ">
                <table class="table table-bordered mt-3 ">
                    <thead>
                    <tr>
                        <th scope="col">User ID</th>
                        <th scope="col">Username</th>
                        <th scope="col">G-mail</th>
                        <th scope="col">Password</th>
                        <th scope="col">Action 1</th>
                        <th scope="col">Action 2</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $db = dbConnect();
                    $sql = "SELECT * FROM users";
                    $result = mysqli_query($db, $sql);
                    if(!$result){
                        die("invalid query!");
                    }
                    while($row=$result->fetch_assoc()){
                        $user_id= $row['user_id'];
                        $usersql="select * from users where user_id='$user_id'";
                        $user_result=mysqli_query($db,$usersql);
                        ?>
                        <tr>
                            <td><?php echo $row['user_id'] ?></td>
                            <td><?php echo $row['username'] ?></td>
                            <td><?php echo $row['email'] ?></td>
                            <td id="password_field"><?php echo $row['password'] ?></td>
                            <td><form action="usertable.php" method="post">
                                    <input type="hidden" name="user_id" value="<?php echo $row['user_id'] ?>">
                                    <button type="submit" name="editsubmit" class="btn btn-success">Edit</button>
                                </form>
                            </td>
                            <td>
                                <form action="usertable.php" method="post">
                                    <input type="hidden" name="user_id" value="<?php echo $row['user_id'] ?>">
                                    <button type="submit" name="deletesubmit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>

                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
require_once "view/adminfooter.php";?>
