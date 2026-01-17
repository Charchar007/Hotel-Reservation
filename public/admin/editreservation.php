<?php
require_once "view/adminheader.php";
require_once "view/adminsidebar.php";
?>
<div class="card shadow mt-3">
    <div class="card-header">
        Reserve Table
    </div>
    <div class="card-body">
    <div class="container-fluid   ">
        <div class="text-center ">
            <table class="table table-bordered mt-3 ">
                <thead>
                <tr>
                    <th scope="col">Reserve No.</th>
                    <th scope="col">Username</th>
                    <th scope="col">Room No</th>
                    <th scope="col">Check In</th>
                    <th scope="col">Check Out</th>
                    <th scope="col">Total Price</th>
                    <th scope="col">Payment Method</th>
                    <th scope="col">Payment Image</th>
                    <th scope="col">Date</th>
                    <th scope="col">Active</th>
                    <th scope="col">Action 1</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $db = dbConnect();
                $sql = "select reserve.* ,users.username from users inner join reserve on users.user_id = reserve.user_id  ";
                $result = mysqli_query($db, $sql);
                if(!$result){
                    die("invalid query!");
                }
                while($row=$result->fetch_assoc()){
                    $reserve_id= $row['reserve_id'];
                    ?>
                    <tr>
                        <td><?php echo $row['reserve_id'] ?></td>
                        <td><?php echo $row['username'] ?></td>
                        <td><?php echo $row['room_id'] ?></td>
                        <td><?php echo $row['checkindate'] ?></td>
                        <td><?php echo $row['checkoutdate'] ?></td>
                        <td><?php echo $row['totalprice'] ?></td>
                        <td><?php echo $row['paymentmethod'] ?></td>
                        <td><?php echo "<img width='150' height='150' src='../images/paymentimgs/$row[payment_img]'>" ?></td>
                        <td><?php echo $row['payment_date'] ?></td>
                        <td><?php
                            if($row['active']==1){
                                echo"<p><a class='btn btn-success' href='activereservation.php?reserve_id=$row[reserve_id]&active=0'>Confirm</a></p>";
                            }else{
                                echo"<p><a class='btn btn-danger' href='activereservation.php?reserve_id=$row[reserve_id]&active=1'>Pending</a></p>";
                            }

                            ?></td>
                        <td>
                            <form action="editreservation.php" method="post">
                                <input type="hidden" name="reserve_id" value="<?php echo $row['reserve_id'] ?>">
                                <button type="submit" name="deletesubmit" class="btn btn-danger">Decline</button>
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
