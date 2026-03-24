<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Ensure projects table has expected columns
$check = mysqli_query($conn, "SHOW COLUMNS FROM projects LIKE 'image'");
if(mysqli_num_rows($check) == 0){
    mysqli_query($conn, "ALTER TABLE projects ADD COLUMN image VARCHAR(255) NULL");
}

$uploadsDir = '../assets/photos/';
if(!is_dir($uploadsDir)){
    mkdir($uploadsDir, 0755, true);
}

$message = '';

// Delete action
if(isset($_GET['delete'])){
    $projId = intval($_GET['delete']);
    $res = mysqli_query($conn, "SELECT image FROM projects WHERE id = $projId");
    if($res && mysqli_num_rows($res) === 1){
        $row = mysqli_fetch_assoc($res);
        if(!empty($row['image']) && file_exists('../' . $row['image'])){
            @unlink('../' . $row['image']);
        }
    }

    mysqli_query($conn, "DELETE FROM projects WHERE id = $projId");
    $message = '✅ Project deleted successfully.';
    header('Location: manage_projects.php?msg=' . urlencode($message));
    exit;
}

// Update action
if(isset($_POST['update'])){
    $projId = intval($_POST['id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $tech = mysqli_real_escape_string($conn, $_POST['tech']);

    $setSql = "title='$title', description='$description', tech_stack='$tech'";

    // image upload if new file provided
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadsDir . $fileName;
        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
            $imagePath = 'assets/photos/' . $fileName;

            // remove old file
            $old = mysqli_query($conn, "SELECT image FROM projects WHERE id=$projId");
            if($old && mysqli_num_rows($old) === 1){
                $oldImage = mysqli_fetch_assoc($old)['image'];
                if(!empty($oldImage) && file_exists('../' . $oldImage)){
                    @unlink('../' . $oldImage);
                }
            }

            $setSql .= ", image='$imagePath'";
        }
    }

    mysqli_query($conn, "UPDATE projects SET $setSql WHERE id=$projId");
    $message = '✅ Project updated successfully.';
    header('Location: manage_projects.php?msg=' . urlencode($message));
    exit;
}

$editProject = null;
if(isset($_GET['edit'])){
    $projId = intval($_GET['edit']);
    $res = mysqli_query($conn, "SELECT * FROM projects WHERE id=$projId");
    if($res && mysqli_num_rows($res) === 1){
        $editProject = mysqli_fetch_assoc($res);
    }
}

$msg = '';
if(isset($_GET['msg'])){
    $msg = htmlspecialchars($_GET['msg']);
}

$projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Projects</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .project-table { width: 100%; border-collapse: collapse; }
        .project-table th, .project-table td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .project-table img { max-width: 120px; max-height: 80px; display: block; }
        .action-links a { margin-right: 8px; }
        .notice { margin: 10px 0; padding: 10px; border: 1px solid #3c9; background: #eef; }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="admin-header">
        <h2>Manage Projects</h2>
        <div>
            <a href="dashboard.php">⬅ Dashboard</a> |
            <a href="add_project.php">➕ Add Project</a> |
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <?php if($msg): ?>
        <div class="notice"><?php echo $msg; ?></div>
    <?php endif; ?>

    <?php if($editProject): ?>
        <h3>Edit Project</h3>
        <form method="POST" enctype="multipart/form-data" class="project-form">
            <input type="hidden" name="id" value="<?php echo $editProject['id']; ?>">
            <input type="text" name="title" value="<?php echo htmlspecialchars($editProject['title']); ?>" required>
            <textarea name="description" required><?php echo htmlspecialchars($editProject['description']); ?></textarea>
            <input type="text" name="tech" value="<?php echo htmlspecialchars($editProject['tech_stack']); ?>" required>
            <div>
                <label>Current image:</label><br>
                <?php if(!empty($editProject['image'])): ?>
                    <img src="../<?php echo htmlspecialchars($editProject['image']); ?>" alt="Project Image">
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </div>
            <input type="file" name="image" accept="image/*">
            <button type="submit" name="update">Update Project</button>
            <a href="manage_projects.php">Cancel</a>
        </form>
    <?php endif; ?>

    <h3>All Projects</h3>
    <table class="project-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Tech Stack</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($project = mysqli_fetch_assoc($projects)): ?>
                <tr>
                    <td><?php echo $project['id']; ?></td>
                    <td><?php echo htmlspecialchars($project['title']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($project['description'])); ?></td>
                    <td><?php echo htmlspecialchars($project['tech_stack']); ?></td>
                    <td>
                        <?php if(!empty($project['image'])): ?>
                            <img src="../<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                    <td class="action-links">
                        <a href="manage_projects.php?edit=<?php echo $project['id']; ?>">✏️ Edit</a>
                        <a href="manage_projects.php?delete=<?php echo $project['id']; ?>" onclick="return confirm('Delete this project?');">🗑️ Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
