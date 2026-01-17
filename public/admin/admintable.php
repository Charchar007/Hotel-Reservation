<?php
require_once "view/adminheader.php";
require_once "view/adminsidebar.php";
?>
<?php
if(isset($_POST['updatesubmit'])){
    $room_id=$_POST["room_id"];
    $username=$_POST["username"];
    $email=$_POST["email"];
    $password=$_POST['password'];
    $db=dbConnect();
    $adminupdatesql = "update admin set username='$username',email='$email', password='$password' where admin_id=1";
    $result = mysqli_query($db,$adminupdatesql);

}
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
                        <th scope="col">Admin name</th>
                        <th scope="col">G-mail</th>
                        <th scope="col">Password</th>
                        <th scope="col">Action 1</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $db = dbConnect();
                    $sql = "SELECT * FROM admin";
                    $result = mysqli_query($db, $sql);
                    if(!$result){
                        die("invalid query!");
                    }
                    while($row=$result->fetch_assoc()){
                        $admin_id= $row['admin_id'];
                        $usersql="select * from admin where admin_id='$admin_id'";
                        $user_result=mysqli_query($db,$usersql);
                        ?>
                        <tr>
                            <td><?php echo $row['username'] ?></td>
                            <td><?php echo $row['email'] ?></td>
                            <td style="-webkit-text-security: disc"><?php echo $row['password'] ?></td>
                            <td>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                    Edit
                                </button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                </table>
            </div>
                <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Admin</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php
                                $db=dbConnect();
                                $adminsql="select * from admin";
                                $result = mysqli_query($db,$adminsql);
                                foreach($result as $row){
                                ?>
                                <form class="form-control" action="#" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="room_id" value="<?php echo $row['admin_id'] ?>">
                                    <div class="form-group mt-3">
                                        <label class="form-label" for="username">Admin name</label>
                                        <input type="text" name="username" id="username" class="form-control" value="<?php echo $row['username'] ?>"/>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label class="form-label" for="email">Email</label>
                                        <input type="text" name="email" id="email" class="form-control" value="<?php echo $row['email'] ?>"/>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label class="form-label" for="password">Password</label>
                                        <input type="password" name="password" id="password" class="form-control" value="<?php echo $row['password'] ?>"/>
                                    </div>

                                    <?php
                                    }

                                    ?>

                                    <div class="form-group mt-3">
                                        <div class="d-flex justify-content-end mt-1">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" name="updatesubmit" class=" ms-2 btn btn-primary">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
require_once "view/adminfooter.php";?>

