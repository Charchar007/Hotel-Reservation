<?php
require_once "view/header.php";
require_once "view/nav.php";
?>
<div class="container-fluid mt-3">
    <div class="row  row-cols-1 row-cols-md-2 g-5">
    <?php
    $db = dbConnect();
    $sql = "SELECT * FROM roomtypes";
    $result = mysqli_query($db, $sql);
    if(!$result){
        die("invalid query!");
    }
    while($row=$result->fetch_assoc()){
    ?>
<div class="col ">
    <div class="card">
    <h5 class="card-header"><?php echo $row['name']; ?></h5>
    <div class="card-body">
        <div id="carouselExampleCaptions<?php echo $row['type_id'] ;?>" class="carousel slide">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions<?php echo $row['type_id']; ?>" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions<?php echo $row['type_id']; ?>" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions<?php echo $row['type_id']; ?>" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                   <?php echo "<img src='images/typeimgs/firstimg/$row[first_img]' class='d-block w-100' alt='...'>" ?>
                    <div class="carousel-caption d-none d-md-block">
                        <h5>First slide label</h5>
                        <p>Some representative placeholder content for the first slide.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <?php echo "<img src='images/typeimgs/secondimg/$row[second_img]' class='d-block w-100' alt='...'>" ?>
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Second slide label</h5>
                        <p>Some representative placeholder content for the second slide.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <?php echo "<img src='images/typeimgs/thirdimg/$row[third_img]' class='d-block w-100' alt='...'>" ?>
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Third slide label</h5>
                        <p>Some representative placeholder content for the third slide.</p>
                    </div>
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions<?php echo $row['type_id']; ?>" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions<?php echo $row['type_id']; ?>" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <h5 class="card-title"></h5>
        <p class="card-text"></p>
       <?php echo"<p><a class='btn btn-primary' href='rooms.php?type_id=$row[type_id]'>Details</a></p>"; ?>
    </div>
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
