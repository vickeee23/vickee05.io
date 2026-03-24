<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Ensure projects table has image column.
$check = mysqli_query($conn, "SHOW COLUMNS FROM projects LIKE 'image'");
if(mysqli_num_rows($check) == 0){
    mysqli_query($conn, "ALTER TABLE projects ADD COLUMN image VARCHAR(255) NULL");
}

if(isset($_POST['add'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $tech = mysqli_real_escape_string($conn, $_POST['tech']);

    $imagePath = NULL;
    if(isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK){
        $uploadsDir = '../assets/photos/';
        if(!is_dir($uploadsDir)){
            mkdir($uploadsDir, 0755, true);
        }

        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadsDir . $fileName;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
            $imagePath = 'assets/photos/' . $fileName;
        }
    }

    $imageSQL = $imagePath ? "'$imagePath'" : 'NULL';

    $query = "INSERT INTO projects (title, description, tech_stack, image) VALUES ('$title', '$description', '$tech', $imageSQL)";
    mysqli_query($conn, $query);

    echo "✅ Project Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Project</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">
    <div class="admin-header">
        <h2>Add Project</h2>
        <a href="dashboard.php">⬅ Back</a>
    </div>

    <form method="POST" enctype="multipart/form-data" class="project-form">
        <input type="text" name="title" placeholder="Project Title" required>
        <textarea name="description" placeholder="Project Description" required></textarea>
        <input type="text" name="tech" placeholder="Tech Stack (HTML, PHP, etc)" required>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit" name="add">Add Project</button>
    </form>
</div>
</body>
</html>