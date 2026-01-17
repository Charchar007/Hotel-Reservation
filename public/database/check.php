<?php

require_once "connection.php";
function registerUser($username, $email, $password)
{
    if (usernameCheck($username) && emailCheck($email) && passwordCheck($password)) {
        return insertUser($username, $email, $password);
    } else {
        return "Fail!";
    }
}

function loginUser($email, $password)
{
    if (emailCheck($email) && passwordCheck($password)) {
        return userLogin($email, $password);
    } else {
        return "Authentication fail!";
    }
}

function loginAdmin($email, $password)
{
    if (emailCheck($email) && passwordCheck($password)) {
        return adminLogin($email, $password);
    }else{
        return "Authentication fail!";
    }
}

function usernameCheck($username)
{
    if (strlen($username) >= 6) {
        return $username;
    } else {
        return false;
    }
}

//$bo= passwordCheck("kHant@as12");
//echo $bo? "true": "false";

function emailCheck($email)
{
    if (strlen($email) >= 15) {
        return $email;
    } else {
        return false;
    }
}

function passwordCheck($password)
{
    if (strlen($password) >= 6) {
        $bol = preg_match('/(=?.*\d)(=?.*[A-Z])(=?.*[a-z])/', $password);
        return $bol;
    } else {
        return false;
    }
}