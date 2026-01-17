<?php
require_once "view/adminheader.php";
require_once "view/adminsidebar.php";
?>
<?php
if(isset($_POST['updatesubmit'])){
    $room_id=$_POST["room_id"];
    $roomtype=$_POST["roomtype"];
    $floor=$_POST["floor"];
    $room_img = $_FILES['image']['name'];
    $view = $_POST["view"];
    $pricepernight = $_POST["pricepernight"];
    $discount = $_POST["discount"];
    $active =$_POST["active"];
    $db=dbConnect();
    $roomupdatesql = "update rooms set type_id='$roomtype',floor='$floor', room_img='$room_img',view='$view',pricepernight='$pricepernight',discount='$discount',active='$active' where room_id='$room_id'";
    $result = mysqli_query($db,$roomupdatesql);
    if($result) {
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/roomimgs/" . $_FILES['image']['name']);
        header("location: editroom.php");
    } else {
        header("location: editroom.php");
    }

}
?>

<?php
if(isset($_POST['editsubmit'])){
    $room_id = $_POST['room_id'];
    $db=dbConnect();
    $roomsql="select * from rooms where room_id='$room_id'";
    $result = mysqli_query($db,$roomsql);
    foreach($result as $roomrow){

?>
    <div class="card ">
        <div class="card-header">
           Edit Room
        </div>
        <div class="card-body">
        <div class="d-flex justify-content-center">
        <div class="card col-md-7 col-lg-7">
            <form class="form-control" action="editroom1.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="room_id" value="<?php echo $roomrow['room_id'] ?>">
                <?php
                $db = dbConnect();
                $sql = "select * from roomtypes";
                $result = mysqli_query($db,$sql);
                if(mysqli_num_rows($result)>0){
                    ?>
                    <div class="form-group mt-4">
                        <label class="form-label" >Active</label>
                        <select class="form-select" aria-label="Default select example" name="roomtype">
                            <?php
                            foreach($result as $row){
                                ?>
                                <option value="<?php echo $row['type_id']; ?>"><?php echo $row['name']; ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <?php

                }else{
                    echo "No data available.";
                }

                ?>

                <div class="form-group mt-2">
                    <select class="form-select" aria-label="Default select example" name="floor">
                        <option selected value="first floor">First floor</option>
                        <option value="second floor">Second floor</option>
                        <option value="third floor">Third floor</option>
                    </select>
                </div>
                <div class="form-group mt-2">
                    <label class="form-label" for="roomimg">Room Image</label>
                    <input type="file" name="image" id="roomimg" class="form-control" accept=".jpg,.jpeg,.png" value="<?php echo $roomrow['room_img'] ?>"/>
                </div>
                <div class="form-group mt-2">
                    <label class="form-label" for="view">View</label>
                    <input type="text" name="view" id="view" class="form-control" value="<?php echo $roomrow['view'] ?>"/>
                </div>
                <div class="form-group mt-2">
                    <label class="form-label" for="pricepernight">Price Per Night</label>
                    <input type="text" name="pricepernight" id="pricepernight" class="form-control" value="<?php echo $roomrow['pricepernight'] ?>"/>
                </div>
                <div class="form-group mt-2">
                    <label class="form-label" for="discount">Discount</label>
                    <input type="text" name="discount" id="discount" class="form-control" value="<?php echo $roomrow['discount'] ?>"/>
                </div>

                <div class="form-group mt-4">
                    <label class="form-label" >Active</label>
                    <select class="form-select" aria-label="Default select example" name="active">
                        <option selected value="1">Available</option>
                        <option value="0">Unavailable</option>
                    </select>
                </div>
                <div class="form-group ">
                    <div class="modal-footer">
                        <a href="editroom.php" class="btn btn-secondary " >Close</a>
                        <button type="submit" name="updatesubmit" class=" ms-2 btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
        </div>
        <?php
    }
}
?>
        </div>
        <div class="card-footer text-body-secondary">
        </div>
    </div>

<?php
require_once "view/adminfooter.php";?>