<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $image_name = time() . '-' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO `ambiencedetails` (name, description, image_path) VALUES ('$name', '$description', '$target_file')";
            if (mysqli_query($con, $sql)) {
                header('location:dashboard.php#ambience');
                exit();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add New Ambience</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .form-container { background-color: #fff; padding: 30px 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h1 { text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        button { display: block; width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 6px; font-size: 1.1rem; cursor: pointer; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Add New Ambience</h1>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group"><label>Name / Title</label><input type="text" name="name" required></div>
            <div class="form-group"><label>Description</label><textarea name="description" rows="4" required></textarea></div>
            <div class="form-group"><label>Image</label><input type="file" name="image" accept="image/*" required></div>
            <button type="submit" name="submit">Add Ambience</button>
        </form>
    </div>
</body>
</html>