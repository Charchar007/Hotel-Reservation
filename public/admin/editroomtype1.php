<?php
require_once "view/adminheader.php";
require_once "view/adminsidebar.php";

?>
<?php
if(isset($_POST['updatesubmit'])){
    $type_id=$_POST["type_id"];
    $name = $_POST["name"];
    $first_img = $_FILES['first_img']['name'];
    $second_img = $_FILES['second_img']['name'];
    $third_img = $_FILES['third_img']['name'];
    $capacity = $_POST["capacity"];
    $facilities = $_POST["facilities"];
    $db=dbConnect();
    $roomtypeupdatesql = "update roomtypes set name='$name',first_img='$first_img',second_img='$second_img',third_img='$third_img',capacity='$capacity',facilities='$facilities' where type_id='$type_id'";
    $result = mysqli_query($db,$roomtypeupdatesql);
    if($result) {
        move_uploaded_file($_FILES['first_img']['tmp_name'], "../images/typeimgs/firstimg/" . $_FILES['first_img']['name']);
        move_uploaded_file($_FILES['second_img']['tmp_name'], "../images/typeimgs/secondimg/" . $_FILES['second_img']['name']);
        move_uploaded_file($_FILES['third_img']['tmp_name'], "../images/typeimgs/thirdimg/" . $_FILES['third_img']['name']);
        header("location: editroomtype.php");
    } else {
        header("location: editroomtype.php");
    }
}
?>

<?php
if(isset($_POST['editsubmit'])){
$type_id = $_POST['type_id'];
$db=dbConnect();
$roomtypesql="select * from roomtypes where type_id='$type_id'";
$result = mysqli_query($db,$roomtypesql);
foreach($result as $roomtyperow){

?>
<div class="card ">
    <div class="card-header">
        Edit Room
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-center">
            <div class="card col-md-7 col-lg-7">
                <form class="form-control" action="editroomtype1.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="type_id" value="<?php echo $roomtyperow['type_id'] ?>">

                    <div class="form-group mt-2">
                        <label class="form-label" for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="<?php echo $roomtyperow['name'] ?>"/>
                    </div>
                    <div class="form-group mt-2">
                        <label class="form-label" for="first_img">First Image</label>
                        <input type="file" name="first_img" id="first_img" class="form-control" value="<?php echo $roomtyperow['first_img'] ?> accept=".jpg,.jpeg,.png" />
                    </div>
                    <div class="form-group mt-2">
                        <label class="form-label" for="second_img">Second Image</label>
                        <input type="file" name="second_img" id="second_img" class="form-control" value="<?php echo $roomtyperow['second_img'] ?> accept=".jpg,.jpeg,.png" />
                    </div>
                    <div class="form-group mt-2">
                        <label class="form-label" for="third_img">Third Image</label>
                        <input type="file" name="third_img" id="third_img" class="form-control" value="<?php echo $roomtyperow['third_img'] ?> accept=".jpg,.jpeg,.png" />
                    </div>
                    <div class="form-group mt-2">
                        <label class="form-label" for="capacity">Capacity</label>
                        <input type="text" name="capacity" id="capacity" class="form-control" value="<?php echo $roomtyperow['capacity'] ?>"/>
                    </div>
                    <div class="form-group mt-2">
                        <label class="form-label" for="facilities">Facilities</label>
                        <input type="text" name="facilities" id="facilities" class="form-control" value="<?php echo $roomtyperow['facilities'] ?>"/>
                    </div>
                    <div class="form-group ">
                        <div class="modal-footer">
                            <a href="editroomtype.php" class="btn btn-secondary " >Close</a>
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
</div>

<?php
require_once "view/adminfooter.php";?>
