<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">

    <div class="admin-header">
        <h2>Admin Panel</h2>
        <a href="logout.php">Logout</a>
    </div>

    <div class="admin-content">
        <a href="add_project.php" class="admin-card">➕ Add Project</a>
        <a href="manage_projects.php" class="admin-card">📁 Manage Projects</a>
        <a href="resume.php"class="admin-card">Resume </a>
    </div>

</div>
</body>
</html>