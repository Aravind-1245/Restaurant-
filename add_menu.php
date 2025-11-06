<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $itemname = $_POST['itemname'];
    $description = $_POST['description'];
    $category = $_POST['category']; // Get category from form
    $amount = $_POST['amount'];

    $sql = "INSERT INTO `menudetails` (itemname, description, category, amount) VALUES ('$itemname', '$description', '$category', '$amount')";
    $result = mysqli_query($con, $sql);

    if ($result) {
        header('location:dashboard.php#menu');
    } else {
        die(mysqli_error($con));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Dish</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .form-container { background-color: #fff; padding: 30px 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h1 { text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #27ae60; }
        .btn { display: block; width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 6px; font-size: 1.1rem; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Add New Menu Item</h1>
        <form method="POST">
            <div class="form-group">
                <label for="itemname">Item Name</label>
                <input type="text" id="itemname" name="itemname" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" required>
                    <option value="">-- Select a Category --</option>
                    <option value="Starters">Starters</option>
                    <option value="Main Dishes">Main Dishes</option>
                    <option value="Desserts">Desserts</option>
                </select>
            </div>
            <div class="form-group">
                <label for="amount">Amount (₹)</label>
                <input type="number" step="0.01" id="amount" name="amount" required>
            </div>
            <button type="submit" name="submit" class="btn">Add Item</button>
        </form>
    </div>
</body>
</html>