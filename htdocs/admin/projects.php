<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$stmt = $conn->query(
    "SELECT * FROM projects ORDER BY created_at DESC"
);

$projects = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-layout">

<aside class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="messages.php">Messages</a>
    <a href="projects.php">Projects</a>
    <a href="logout.php">Logout</a>
</aside>

<main class="dashboard-content">

    <h1>Manage Projects</h1>

    <a href="add_project.php" class="admin-btn">
        + Add New Project
    </a>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Technologies</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($projects as $project): ?>

                <tr>
                    <td><?= (int)$project["id"] ?></td>

                    <td>
                        <?php if ($project["image"]): ?>
                            <img
                                src="../<?= htmlspecialchars($project["image"]) ?>"
                                width="70"
                                alt="Project image">
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($project["title"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($project["technologies"]) ?>
                    </td>

                    <td>
                        <a href="edit_project.php?id=<?= (int)$project["id"] ?>">
                            Edit
                        </a>

                        <form action="delete_project.php"
                              method="POST"
                              onsubmit="return confirm('Delete this project?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$project["id"] ?>">

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

    </div>

    </main>

    </div>

</div>

</body>
</html>
