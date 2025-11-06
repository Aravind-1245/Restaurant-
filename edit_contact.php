<?php
include 'connect.php';

// Initialize variables to avoid errors
$id = '';
$name = '';
$email = '';
$phonenumber = '';
$message = '';

// Check if an ID is passed in the URL (for loading the data to edit)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM `contactdetails` WHERE id=$id";
    $result = mysqli_query($con, $sql);
    
    if($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        // Assign fetched data to variables
        $name = $row['name'];
        $email = $row['email'];
        $phonenumber = $row['phonenumber'];
        $message = $row['message'];
    } else {
        die("Record not found.");
    }
}

// Check if the form has been submitted (for updating the data)
if (isset($_POST['submit'])) {
    // Get data from the form
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phonenumber = $_POST['phonenumber'];
    $message = $_POST['message'];

    // Create the SQL UPDATE query
    $sql = "UPDATE `contactdetails` SET name='$name', email='$email', phonenumber='$phonenumber', message='$message' WHERE id=$id";

    // Execute the query
    $result = mysqli_query($con, $sql);

    if ($result) {
        // If update is successful, redirect back to the dashboard
        header('location:dashboard.php');
        exit(); // It's a good practice to exit after a redirect
    } else {
        die(mysqli_error($con));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact Details</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fa;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .form-container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }
        h1 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2980b9;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #2471a3;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Edit Contact Message</h1>
        <form method="POST" action="edit_contact.php">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>

            <div class="form-group">
                <label for="phonenumber">Phone Number</label>
                <input type="text" id="phonenumber" name="phonenumber" value="<?php echo htmlspecialchars($phonenumber); ?>" required>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" required><?php echo htmlspecialchars($message); ?></textarea>
            </div>

            <button type="submit" name="submit" class="btn">Update Details</button>
        </form>
    </div>
</body>
</html>