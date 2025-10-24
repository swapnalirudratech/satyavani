<?php

include '../admin/admin/config/conn.php';
// session_start();
if (isset($_POST['id'])) {
    // $username = $_POST['username'];
    // $password = $_POST['password'];
    // echo $username;
    $id = $_POST['id'];
    // echo $id;
    $update = "DELETE FROM `application` WHERE id = $id";
    $runupdate = mysqli_query($conn,$update);
    if($runupdate){
        $_SESSION['deleteapp']= "delete";
        echo"ok";
    }

}

?>