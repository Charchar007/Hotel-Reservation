<?php
require_once "view/header.php";
require_once "view/nav.php";
?>

<?php
    if(isset ($_POST['book_now'])){
         $room_id = $_POST['room_id'];
            $db=dbConnect();
            $roomsql="select * from rooms where room_id='$room_id'";
            $result = mysqli_query($db,$roomsql);

}

?>

<div class="container bg-secondary">
<div class="container-fluid mt-5">
    <div class="row  row-cols-1 row-cols-md-3  g-5">
        <?php
        $db = dbConnect();
        $sql="select * from rooms where active='1'";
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
                        <li class="list-group-item">Active - <?php if($row['active']==1){echo"<a class='btn btn-success'>Available</a>";}else{echo"<a class='btn btn-danger' >Unavailable</a>";} ?></li>
                    </ul>
                    <div class="card-body">
                        <form method="post" action="reservation2.php?room_id=<?php echo $row['room_id']; ?>">
                            <input type="hidden" name="room_id" id="room_id" value="<?php echo $row['room_id'];?>"/>
                            <input type="hidden" name="pricepernight" id="pricepernight" value=" <?php echo $row['pricepernight']; ?>"/>
                            <input type="hidden" name="discount" id="discount"  value="<?php echo $row['discount']; ?>"/>
                            <button type="submit" name="book_now" class="btn btn-warning">Book Now</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>
</div>

<?php
require_once "view/footer.php";
?>
