<?php
require_once "view/header.php";
require_once "view/nav.php";
?>


<form action="reservation1.php" method="post">
    <button type="submit" name="checkavailable" class="btn btn-success">Check Availability</button>
</form>
<div class="container-fluid mt-3">
    <div class="row  row-cols-1 row-cols-md-3 g-5">
        <?php
        $db = dbConnect();
        $sql="select * from rooms";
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
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<?php
require_once "view/footer.php";
?>
