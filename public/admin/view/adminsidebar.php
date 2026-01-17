<div class="wrapper">
    <aside class="active" id="sidebar">
        <div class="d-flex">
            <button class="toggle-btn" type="button">
                <i class="lni lni-grid-alt"></i>
            </button>
            <div class="sidebar-logo">
                <?php
                if(checkSession("username")){
                $db= dbConnect();
                $sql="select username from admin where admin_id=1 ";
                $result=mysqli_query($db,$sql);
                while($row=$result->fetch_assoc()) {
                    $admin = $row['username'];
                    if (getSession('username') == $admin) {
                        echo "<a href='#'>" . getSession('username') . "</a>";
                    }
                }
                }else{
                    echo "<a href='#' class='sidebar-link'><i class='lni lni-user'></i><span>Account</span></a>";
                }
                ?>
            </div>
        </div>

            <li class="sidebar-item">
                <a href='usertable.php'  class='sidebar-link'>
                    <i class='lni lni-users'></i>
                    <span>Users</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="editroom.php" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                   data-bs-target="#room" aria-expanded="false" aria-controls="room">
                    <i class="fa fa-home-user"></i>
                    <span>Rooms</span>
                </a>
                <ul id="room" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                        <a href="editroomtype.php" class="sidebar-link">Room Types</a>
                    </li>
                    <li class="sidebar-item">
                        <a href="editroom.php" class="sidebar-link">Rooms</a>
                    </li>
                </ul>
            </li>
            <li class="sidebar-item">
                <a href="editreservation.php" class="sidebar-link">
                    <i class="fa fa-calendar-days"></i>
                    <span>Reservation</span>
                </a>
            </li>
        <li class="sidebar-item">
            <a href='user_feedback.php'  class='sidebar-link'>
                <i class='fas fa-message'></i>
                <span>Users' Feedback</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href='admintable.php'  class='sidebar-link'>
                <i class='lni lni-cog'></i>
                <span>Setting</span>
            </a>
        </li>
        </ul>

        <div class="sidebar-footer">
            <?php
            if(checkSession("username")) {
                echo "<a href='../logout.php' class='sidebar-link'>
                <i class='lni lni-exit'></i>
                <span>Logout</span>
            </a>";
            }
            ?>
        </div>
    </aside>
    <div class="main">

