<?php

define("DB_HOST", '127.0.0.1');
define("DB_NAME", 'hotelreservation');
define("DB_USER", 'root');
define("DB_PASS", '');

function dbConnect()
{
    $db = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME,3306);
    if (mysqli_connect_errno()) {
        echo "conncetion fail!";
    } else {
       return $db;
    }
}

function insertUser($username, $email, $password)
{
    $db = dbConnect();
    $qry = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($db, $qry);
    if (mysqli_num_rows($result) > 0) {
        return "Email already used!";
    } else {
        $qry = "INSERT INTO users (username,email,password)
             VALUES ('$username','$email','$password')";
        $result = mysqli_query($db, $qry);
        if ($result == 1) {
            return "Register successful!";
        } else {
            return "Register fail!";
        }
    }

}

function userLogin($email,$password)
{
    $db = dbConnect();
    $qry = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($db, $qry);
    if (mysqli_num_rows($result) > 0) {
        $qry = "SELECT username FROM users WHERE email='$email' AND password='$password'";
        $result = mysqli_query($db, $qry);
        if ($result) {
            $username = "";
            foreach ($result as $str) {
                $username = $str["username"];
            }
            setSession("username", $username);
            setSession("email", $email);
            return "login success!";
        } else {
            return "login fail!";
        }

    }else {
        return "Email doesn't register!";
    }

}

function adminLogin($email,$password)
{
    $db = dbConnect();
    $qry = "SELECT * FROM admin WHERE email='$email'";
    $result = mysqli_query($db, $qry);
    if (mysqli_num_rows($result) > 0) {
        $qry = "SELECT username FROM admin WHERE email='$email' AND password='$password'";
        $result = mysqli_query($db, $qry);
        if ($result) {
            $username = "";
            foreach ($result as $str) {
                $username = $str["username"];
            }
            setSession("username", $username);
            setSession("email", $email);
            return "login success!";
        } else {
            return "login fail!";
        }

    }else {
        return "Email doesn't register!";
    }

}

function deleteUser($userid){
    $db = dbConnect();
    $sql = "delete from users where userid=$userid";
    mysqli_query($db,$sql);
}


function insertRoom($roomtype,$floor,$room_img,$view,$pricepernight,$discount,$active){
    $db=dbConnect();
    $sql = "insert into rooms(type_id,floor,room_img,view,pricepernight,discount,active) values ('$roomtype','$floor','$room_img','$view','$pricepernight','$discount','$active')";
    $result = mysqli_query($db,$sql);
}

function insertRoomtype($name,$first_img,$second_img,$third_img,$capacity,$facilities){
    $db=dbConnect();
    $sql ="insert into roomtypes(name,first_img,second_img,third_img,capacity,facilities) values ('$name','$first_img','$second_img','$third_img','$capacity','$facilities')";
    $result = mysqli_query($db,$sql);
}
