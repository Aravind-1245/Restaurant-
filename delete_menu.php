<?php
include 'connect.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "DELETE FROM `menudetails` WHERE id=$id";
    $result = mysqli_query($con, $sql);

    if($result){
        header('location:dashboard.php#menu');
    } else {
        die(mysqli_error($con));
    }
}
?>