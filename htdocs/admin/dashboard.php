<?php
session_start();

// Use the same session check as your existing admin login.
// Example:
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: login.php");
//     exit;
// }

require_once "../config/database.php";

// Your database file should provide a PDO connection named $pdo.

$totalMessages = $pdo->query(
    "SELECT COUNT(*) FROM contact_messages"
)->fetchColumn();

$unreadMessages = $pdo->query(
    "SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'"
)->fetchColumn();

$totalProjects = $pdo->query(
    "SELECT COUNT(*) FROM projects"
)->fetchColumn();

$totalSkills = $pdo->query(
    "SELECT COUNT(*) FROM skills"
)->fetchColumn();

$totalEducation = $pdo->query(
    "SELECT COUNT(*) FROM education"
)->fetchColumn();

$totalServices = $pdo->query(
    "SELECT COUNT(*) FROM services"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<?php require_once "includes/sidebar.php"; ?>

<div class="admin-main">

    <?php require_once "includes/header.php"; ?>

    <main class="admin-content">

        <section class="dashboard-welcome">
            <h2>Welcome to Admin Dashboard 👋</h2>
            <p>Here is an overview of your portfolio website.</p>
        </section>

        <section class="stats-grid">

            <div class="stat-card">
                <h3>Total Messages</h3>
                <p class="stat-number">
                    <?= (int)$totalMessages ?>
                </p>
            </div>

            <div class="stat-card">
                <h3>Unread Messages</h3>
                <p class="stat-number">
                    <?= (int)$unreadMessages ?>
                </p>
            </div>

            <div class="stat-card">
                <h3>Total Projects</h3>
                <p class="stat-number">
                    <?= (int)$totalProjects ?>
                </p>
            </div>

            <div class="stat-card">
                <h3>Total Skills</h3>
                <p class="stat-number">
                    <?= (int)$totalSkills ?>
                </p>
            </div>

            <div class="stat-card">
                <h3>Education Records</h3>
                <p class="stat-number">
                    <?= (int)$totalEducation ?>
                </p>
            </div>

            <div class="stat-card">
                <h3>Total Services</h3>
                <p class="stat-number">
                    <?= (int)$totalServices ?>
                </p>
            </div>

        </section>

        <section class="quick-actions">

            <h2>Quick Actions</h2>

            <div class="action-grid">

                <a href="projects.php" class="action-card">
                    <h3>💼 Manage Projects</h3>
                    <p>Add, edit, and delete portfolio projects.</p>
                </a>

                <a href="skills.php" class="action-card">
                    <h3>⚡ Manage Skills</h3>
                    <p>Update your technical skills.</p>
                </a>

                <a href="messages.php" class="action-card">
                    <h3>✉️ View Messages</h3>
                    <p>Read messages from website visitors.</p>
                </a>

                <a href="education.php" class="action-card">
                    <h3>🎓 Manage Education</h3>
                    <p>Update your academic information.</p>
                </a>

                <a href="services.php" class="action-card">
                    <h3>🛠️ Manage Services</h3>
                    <p>Manage services you provide.</p>
                </a>

                <a href="settings.php" class="action-card">
                    <h3>⚙️ Portfolio Settings</h3>
                    <p>Manage your profile, About section, and social links.</p>
                </a>

            </div>

        </section>

    </main>

    <?php require_once "includes/footer.php"; ?>

</div>

<script src="../assets/js/admin.js"></script>

</body>
</html>
