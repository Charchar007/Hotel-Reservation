<?php
require_once "view/header.php";
require_once "view/nav.php";
?>
<?php
if(isset($_POST['confirmBooking'])){

    $user_id = $_POST['user_id'];
    $room_id = $_POST['room_id'];
    $checkindate = $_POST['checkindate'];
    $checkoutdate = $_POST['checkoutdate'];
    $totalprice = $_POST['totalprice'];
    $paymentmethod = $_POST['paymentmethod'];
    $payment_img = $_FILES['payment_img']['name'];
    $payment_date = date("Y-m-d H:i:s");
    $active = $_POST['active'];
        $username = getSession('username');
        $db=dbConnect();
        $sqlusers = "select user_id from users where username='$username'";
        $result = mysqli_query($db,$sqlusers);
        while($row=$result->fetch_assoc()){
            $user_id= $row['user_id'];
            $sqlreserve = "insert into reserve(user_id,room_id,checkindate,checkoutdate,totalprice,paymentmethod,payment_img,payment_date,active) values ('$user_id','$room_id','$checkindate','$checkoutdate','$totalprice','$paymentmethod','$payment_img','$payment_date','$active')";
            $resultreserve = mysqli_query($db,$sqlreserve);
            if($resultreserve) {
                move_uploaded_file($_FILES['payment_img']['tmp_name'], "images/paymentimgs/" . $_FILES['payment_img']['name']);

                echo "<div class='alert alert-success alert-dismissible fade show' role='alert' id='myAlert'>
                      <strong>Booking Add Successfully!</strong> 
                      <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                      </div>";
            } else {
                echo "fails";
            }
        }
}


?>
<div class = "container ">
    <div class="d-flex justify-content-center">
    <div class="container-fluid mt-3">
        <div class="row  row-cols-1 row-cols-md-2 g-5">
            <?php
            $room_id=$_POST['room_id'];
            $db = dbConnect();
            $sql="select * from rooms where room_id='$room_id'";
            $result=mysqli_query($db,$sql);
            while($row=$result->fetch_assoc()){
                $type_id= $row['type_id'];
                $typesql="select * from roomtypes where type_id='$type_id'";
                $type_result=mysqli_query($db,$typesql);
                ?>
                <div class="col">
                    <div class="card " >
                        <?php echo "<img  height='250' class='card-img-top'  src='images/roomimgs/$row[room_img]'>" ?>
                        <div class="card-body">
                            <h5 class="card-title">Card title</h5>
                            <p class="card-text"></p>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Room No - <?php echo $row['room_id'] ?></li>
                            <li class="list-group-item"><?php foreach($type_result as $type_row){ echo $type_row['name'];}?></li>
                            <li class="list-group-item">Floor - <?php echo $row['floor'] ?></li>
                            <li class="list-group-item">View -<?php echo $row['view'] ?></li>
                            <li class="list-group-item">Price Per Night - <?php echo $row['pricepernight'] ?> mmk</li>
                            <li class="list-group-item">Discount - <?php echo $row['discount'] ?> %</li>
                        </ul>
                        <div class="card-body">
                            <a href="reservation1.php" class="card-link btn btn-warning">Back</a>
                        </div>
                    </div>
                </div>
<!--reservationform-->

    <div class="card ">
    <div class="card-header">
       Reservation Details
    </div>
    <div class="card-body">
    <div class="d-flex justify-content-center">
    <div class="card col-sm-12 col-md-12 col-lg-12">
    <form class="form-control" action="reservation2.php" method="post" enctype="multipart/form-data">
    <div class="form-group mt-2">
        <label class="form-label" for="user_id">Username</label>
        <input type="text" name="user_id" id="user_id" class="form-control"  value="<?php echo getSession('username')?>"/>
    </div>
    <div class="form-group mt-2">
        <label class="form-label" for="room_id">Room ID</label>
        <input type="text" name="room_id" id="room_id" class="form-control" value="<?php echo $row['room_id'];?>"/>
    </div>
    <div class="form-group mt-2">
        <label class="form-label" for="checkindate">Check In Date</label>
        <input type="date" name="checkindate" id="checkindate" class="form-control" value=""/>
    </div>
    <div class="form-group mt-2">
        <label class="form-label" for="checkoutdate">Check Out Date</label>
        <input type="date" name="checkoutdate" id="checkoutdate" class="form-control" value=""/>
    </div>
        <input type="hidden" name="pricepernight" id="pricepernight" class="form-control" value=" <?php echo $row['pricepernight']; ?>"/>
        <input type="hidden" name="discount" id="discount" class="form-control" value="<?php echo $row['discount']; ?>"/>
    <div class="form-group mt-2">
        <label class="form-label" for="totalprice">Total Price</label>
        <input type="text" name="totalprice" id="totalprice" class="form-control" value="" readonly/>
    </div>
    <div class="form-group mt-2">
        <label class="form-label" for="paymentmethod">Payment</label>
        <select class="form-select" aria-label="Default select example" name="paymentmethod">
           <option selected value="KBZ pay">KBZ pay</option>
        </select>
    </div>
    <div class="form-group mt-2">
        <label class="form-label" for="payment_img">Payment Image</label>
        <input type="file" name="payment_img" id="payment_img" class="form-control" value=""/>
    </div>
        <input type="hidden" name="active" class="form-control" value="0"/>
    <div class="form-group mt-4 ">
        <div class="modal-footer">
          <button type="submit" name="confirmBooking" class=" ms-2 btn btn-primary">Confirm Booking</button>
        </div>
    </div>
    </form>
    </div>
    </div>

<!--reservationform-->
                <?php
            }
            ?>
    </div>
    </div>
        </div>
    </div>

<?php
require_once "view/footer.php";
?>