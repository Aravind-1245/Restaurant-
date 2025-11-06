<?php
include 'connect.php';
$id = $_GET['id'];
$sql = "SELECT * FROM `ambiencedetails` WHERE id=$id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $new_image_path = $row['image_path'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0 && !empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $image_name = time() . '-' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            if (file_exists($row['image_path'])) { unlink($row['image_path']); }
            $new_image_path = $target_file;
        }
    }

    $sql_update = "UPDATE `ambiencedetails` SET name='$name', description='$description', image_path='$new_image_path' WHERE id=$id";
    if (mysqli_query($con, $sql_update)) {
        header('location:dashboard.php#ambience');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Ambience</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .form-container { background-color: #fff; padding: 30px 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h1 { text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        img.current-image { max-width: 150px; border-radius: 6px; margin-top: 10px; }
        button { display: block; width: 100%; padding: 12px; background-color: #2980b9; color: white; border: none; border-radius: 6px; font-size: 1.1rem; cursor: pointer; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Edit Ambience</h1>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group"><label>Name / Title</label><input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required></div>
            <div class="form-group"><label>Description</label><textarea name="description" rows="4" required><?php echo htmlspecialchars($row['description']); ?></textarea></div>
            <div class="form-group"><label>Current Image</label><br><img src="<?php echo htmlspecialchars($row['image_path']); ?>" class="current-image"></div>
            <div class="form-group"><label>Upload New Image (optional)</label><input type="file" name="image" accept="image/*"></div>
            <button type="submit" name="submit">Update Ambience</button>
        </form>
    </div>
</body>
</html>