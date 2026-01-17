<?php
require_once "view/header.php";
require_once "view/nav.php";
?>

<div class="container">
    <table class="table table-bordered mt-3 ">
        <thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">Username</th>
            <th scope="col">Room ID</th>
            <th scope="col">Room Type</th>
            <th scope="col">Floor</th>
            <th scope="col">Check In</th>
            <th scope="col">Check Out</th>
            <th scope="col">Total Price</th>
            <th scope="col">Date</th>
            <th scope="col">Active</th>
        </tr>
        </thead>
        <tbody id="table-body">
        <?php
$username = getSession('username');
        $db = dbConnect();
        $sql = "SELECT reserve.reserve_id,users.username,reserve.room_id,rooms.type_id,rooms.floor,reserve.checkindate,reserve.checkoutdate,reserve.totalprice,reserve.payment_date,reserve.active  FROM reserve inner join users on reserve.user_id=users.user_id  inner join rooms on reserve.room_id = rooms.room_id where username='$username'";
        $result = mysqli_query($db, $sql);
        while($row=$result->fetch_assoc()){
            $type_id= $row['type_id'];
            $type_sql="select name from roomtypes where type_id='$type_id'";
            $type_result=mysqli_query($db,$type_sql);
            while($type_row=$type_result->fetch_assoc()){
            ?>
            <tr>
                <td></td>
                <td><?php echo $row['username'] ?></td>
                <td><?php echo $row['room_id'] ?></td>
                <td><?php echo $type_row['name'] ?></td>
                <td><?php echo $row['floor'] ?></td>
                <td><?php echo $row['checkindate'] ?></td>
                <td><?php echo $row['checkoutdate'] ?></td>
                <td><?php echo $row['totalprice'] ?></td>
                <td><?php echo $row['payment_date'] ?></td>
                <td><?php
                    if($row['active']==1){
                        echo"<p><a class='btn btn-success' >Confirmed</a></p>";
                    }else{
                        echo"<p><a class='btn btn-danger' >Waiting</a></p>";
                    }

                    ?></td>

            </tr>
            <?php
            }
        }
        ?>
        </tbody>
    </table>


</div>

<?php
require_once "view/footer.php";
?>
