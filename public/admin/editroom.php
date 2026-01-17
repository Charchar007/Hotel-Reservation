<?php
require_once "view/adminheader.php";
require_once "view/adminsidebar.php";
?>
<?php
if(isset($_POST["addsubmit"])){
    $roomtype=$_POST["roomtype"];
    $floor=$_POST["floor"];
    $room_img = $_FILES['image']['name'];
    $view = $_POST["view"];
    $pricepernight = $_POST["pricepernight"];
    $discount = $_POST["discount"];
    $active =$_POST["active"];

        $db=dbConnect();
        $sql = "insert into rooms(type_id,floor,room_img,view,pricepernight,discount,active) values ('$roomtype','$floor','$room_img','$view','$pricepernight','$discount','$active')";
        $result = mysqli_query($db,$sql);
        if($result) {
            move_uploaded_file($_FILES['image']['tmp_name'], "../images/roomimgs/" . $_FILES['image']['name']);
            header("location: editroom.php");
        } else {
            header("location: editroom.php");
        }
}

?>
<?php
if(isset($_POST['deletesubmit'])){
    $room_id=$_POST['room_id'];
    $db=dbConnect();
    $roomdeletesql="delete from rooms where room_id='$room_id'";
    $result = mysqli_query($db,$roomdeletesql);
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
                            <form class="form-control" action="editroom.php" method="post" enctype="multipart/form-data">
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
                                        <input type="file" name="image" id="roomimg" class="form-control" accept=".jpg,.jpeg,.png" />
                                    </div>
                                    <div class="form-group mt-2">
                                        <label class="form-label" for="view">View</label>
                                        <input type="text" name="view" id="view" class="form-control" />
                                    </div>
                                    <div class="form-group mt-2">
                                        <label class="form-label" for="pricepernight">Price Per Night</label>
                                        <input type="text" name="pricepernight" id="pricepernight" class="form-control" />
                                    </div>
                                    <div class="form-group mt-2">
                                        <label class="form-label" for="discount">Discount</label>
                                        <input type="text" name="discount" id="discount" class="form-control" />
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
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" name="addsubmit" class="btn btn-primary">Add</button>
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
                            <th scope="col">Room No.</th>
                            <th scope="col">Type</th>
                            <th scope="col">Floor</th>
                            <th scope="col">Room Image</th>
                            <th scope="col">View</th>
                            <th scope="col">Price Per Night</th>
                            <th scope="col">Discount</th>
                            <th scope="col">Active</th>
                            <th scope="col">Action 1</th>
                            <th scope="col">Action 2</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php

                        $db = dbConnect();
                        $sql = "SELECT * FROM rooms";
                        $result = mysqli_query($db, $sql);
                        if(!$result){
                            die("invalid query!");
                        }
                        while($row=$result->fetch_assoc()){
                            $type_id= $row['type_id'];
                            $typesql="select * from roomtypes where type_id='$type_id'";
                            $type_result=mysqli_query($db,$typesql);
                            ?>
                            <tr>
                             <td><?php echo $row['room_id'] ?></td>
                             <td><?php foreach($type_result as $type_row){ echo $type_row['name'];}?></td>
                             <td><?php echo $row['floor'] ?></td>
                             <td><?php echo "<img width='150' height='150' src='../images/roomimgs/$row[room_img]'>" ?></td>
                             <td><?php echo $row['view'] ?></td>
                             <td><?php echo $row['pricepernight'] ?></td>
                             <td><?php echo $row['discount'] ?></td>
                             <td><?php
                                 if($row['active']==1){
                                     echo"<p><a class='btn btn-success' href='active.php?room_id=$row[room_id]&active=0'>Available</a></p>";
                                 }else{
                                     echo"<p><a class='btn btn-danger' href='active.php?room_id=$row[room_id]&active=1'>Unavailable</a></p>";
                                 }
                                 ?></td>
                             <td><form action="editroom1.php" method="post">
                                     <input type="hidden" name="room_id" value="<?php echo $row['room_id'] ?>">
                                     <button type="submit" name="editsubmit" class="btn btn-success">Edit</button>
                                 </form>
                             </td>
                             <td>
                                 <form action="editroom.php" method="post">
                                     <input type="hidden" name="room_id" value="<?php echo $row['room_id'] ?>">
                                     <button type="submit" name="deletesubmit" class="btn btn-danger">Delete</button>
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
