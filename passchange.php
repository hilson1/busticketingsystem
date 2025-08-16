<?php
require 'connection.php';
session_start();
if(!isset($_SESSION['userid'])){
    header('location:login.php');
}
$userid = $_SESSION['userid'];
if(isset($_POST['changepassu'])){
    $oldpass=$_POST['opassword'];
    $newpass=$_POST['password'];
    $cnewpass=$_POST['cpassword'];
    $sql = "select * from users where uid='$userid' and password='$oldpass'";
    $result = $conn -> query($sql);
    if($result->num_rows>0){
        if($newpass === $cnewpass){
        $updateQuery = "update users set password='$newpass' where uid='$userid'"; 
        if($conn->query($updateQuery)){
            echo('<script>alert("Update successful");</script>');
        }
        else{
            echo('<script>alert("Update Unsuccessful");</script>');
        }
        }
        else{
            echo('<script>alert("The new password is missmatch .");</script>');
        }
    }
    else{
        echo('<script>alert("The old password is incorrect. ");</script>');
    }
}
?>