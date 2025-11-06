<?php
include 'connect.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql_select = "SELECT image_path FROM `ambiencedetails` WHERE id=$id";
    $result_select = mysqli_query($con, $sql_select);
    if($row = mysqli_fetch_assoc($result_select)){
        if(file_exists($row['image_path'])){
            unlink($row['image_path']);
        }
    }
    $sql_delete = "DELETE FROM `ambiencedetails` WHERE id=$id";
    if(mysqli_query($con, $sql_delete)){
        header('location:dashboard.php#ambience');
    } else {
        die(mysqli_error($con));
    }
}
?>