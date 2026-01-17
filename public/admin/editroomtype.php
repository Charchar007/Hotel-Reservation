<?php
require_once "view/adminheader.php";
require_once "view/adminsidebar.php";
require_once "../database/connection.php";
if(isset($_POST["submit"])) {
    $name = $_POST["name"];
    $first_img = $_FILES['first_img']['name'];
    $second_img = $_FILES['second_img']['name'];
    $third_img = $_FILES['third_img']['name'];
    $capacity = $_POST["capacity"];
    $facilities = $_POST["facilities"];
    $db=dbConnect();
    $sql ="insert into roomtypes(name,first_img,second_img,third_img,capacity,facilities) values ('$name','$first_img','$second_img','$third_img','$capacity','$facilities')";
    $result = mysqli_query($db,$sql);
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
if(isset($_POST['deletesubmit'])){
    $type_id=$_POST['type_id'];
    $db=dbConnect();
    $roomtypedeletesql="delete from roomtypes where type_id='$type_id'";
    $result = mysqli_query($db,$roomtypedeletesql);
}
?>
<div class="card shadow mt-3">
    <div class="card-header">
        Room Table
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Add
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form class="form-control" action="editroomtype.php" method="post" enctype="multipart/form-data">
                            <div class="form-group mt-2">
                                <label class="form-label" for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" />
                            </div>
                            <div class="form-group mt-2">
                                <label class="form-label" for="first_img">First Image</label>
                                <input type="file" name="first_img" id="first_img" class="form-control" accept=".jpg,.jpeg,.png" />
                            </div>
                            <div class="form-group mt-2">
                                <label class="form-label" for="second_img">Second Image</label>
                                <input type="file" name="second_img" id="second_img" class="form-control" accept=".jpg,.jpeg,.png" />
                            </div>
                            <div class="form-group mt-2">
                                <label class="form-label" for="third_img">Third Image</label>
                                <input type="file" name="third_img" id="third_img" class="form-control" accept=".jpg,.jpeg,.png" />
                            </div>
                            <div class="form-group mt-2">
                                <label class="form-label" for="capacity">Capacity</label>
                                <input type="text" name="capacity" id="capacity" class="form-control" />
                            </div>
                            <div class="form-group mt-2">
                                <label class="form-label" for="facilities">Facilities</label>
                                <input type="text" name="facilities" id="facilities" class="form-control" />
                            </div>
                            <div class="form-group ">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" name="submit" class="btn btn-primary">Add</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="container-fluid   ">
            <div class="text-center ">
                <table class="table table-bordered mt-3 ">
                    <thead>
                    <tr>
                        <th scope="col">Type No.</th>
                        <th scope="col">Name</th>
                        <th scope="col">First Image</th>
                        <th scope="col">Second Image</th>
                        <th scope="col">Third Image</th>
                        <th scope="col">Capacity</th>
                        <th scope="col">Facilities</th>
                        <th scope="col">Edit</th>
                        <th scope="col">Delete</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php

                    $db = dbConnect();
                    $sql = "SELECT * FROM roomtypes";
                    $result = mysqli_query($db, $sql);
                    if(!$result){
                        die("invalid query!");
                    }
                    while($row=$result->fetch_assoc()){
                        ?>
                        <tr>
        <td><?php echo $row['type_id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo "<img width='150' height='150' src='../images/typeimgs/firstimg/$row[first_img]'>" ?></td>
        <td><?php echo "<img width='150' height='150' src='../images/typeimgs/secondimg/$row[second_img]'>" ?></td>
        <td><?php echo "<img width='150' height='150' src='../images/typeimgs/thirdimg/$row[third_img]'>" ?></td>
        <td><?php echo $row['capacity']; ?></td>
        <td><?php echo $row['facilities']; ?></td>
        <td>
            <form action="editroomtype1.php" method="post">
                <input type="hidden" name="type_id" value="<?php echo $row['type_id'] ?>">
                <button type="submit" name="editsubmit" class="btn btn-success">Edit</button>
            </form>
        </td>
        <td>
            <form action="editroomtype.php" method="post">
                <input type="hidden" name="type_id" value="<?php echo $row['type_id'] ?>">
                <button type="submit" name="deletesubmit" class="btn btn-danger">Delete</button>
            </form>
        </td>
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
require_once "view/adminfooter.php";
?>



