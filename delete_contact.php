<?php
// Include the database connection file
include 'connect.php';

// Check if the 'id' parameter is set in the URL
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Create the SQL DELETE query
    $sql = "DELETE FROM `contactdetails` WHERE id=$id";

    // Execute the query
    $result = mysqli_query($con, $sql);

    // Check if the query was successful
    if($result){
        // If successful, redirect back to the dashboard
        header('location:dashboard.php');
    } else {
        // If there was an error, display it
        die(mysqli_error($con));
    }
}
?>