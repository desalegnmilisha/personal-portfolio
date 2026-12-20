<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$message = "";

// ADD SERVICE
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["add_service"])) {

    $title = trim($_POST["service_title"]);
    $description = trim($_POST["service_description"]);
    $icon = trim($_POST["icon"]);

    if ($title === "" || $description === "") {
        $message = "Please fill in all required fields.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO services
             (service_title, service_description, icon)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$title, $description, $icon]);

        header("Location: services.php?success=added");
        exit();
    }
}

// UPDATE SERVICE
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["update_service"])) {

    $id = (int)$_POST["id"];
    $title = trim($_POST["service_title"]);
    $description = trim($_POST["service_description"]);
    $icon = trim($_POST["icon"]);

    if ($id <= 0 || $title === "" || $description === "") {
        $message = "Please enter valid service information.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE services
             SET service_title = ?,
                 service_description = ?,
                 icon = ?
             WHERE id = ?"
        );

        $stmt->execute([$title, $description, $icon, $id]);

        header("Location: services.php?success=updated");
        exit();
    }
}

// DELETE SERVICE
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["delete_service"])) {

    $id = (int)$_POST["id"];

    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: services.php?success=deleted");
    exit();
}

// GET ALL SERVICES
$stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// GET SERVICE FOR EDIT
$editService = null;

if (isset($_GET["edit"])) {
    $editId = (int)$_GET["edit"];

    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$editId]);

    $editService = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Services Management</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-container">

    <h1>Services Management</h1>

    <?php if (isset($_GET["success"])): ?>
        <p style="color:green;">
            Service <?= e($_GET["success"]) ?> successfully!
        </p>
    <?php endif; ?>

    <?php if ($message !== ""): ?>
        <p style="color:red;"><?= e($message) ?></p>
    <?php endif; ?>

    <h2><?= $editService ? "Edit Service" : "Add New Service" ?></h2>

    <form method="POST">

        <?php if ($editService): ?>
            <input type="hidden" name="id"
                   value="<?= e($editService["id"]) ?>">
        <?php endif; ?>

        <label>Service Title</label>

        <input type="text"
               name="service_title"
               value="<?= e($editService["service_title"] ?? "") ?>"
               required>

        <label>Service Description</label>

        <textarea name="service_description"
                  rows="5"
                  required><?= e($editService["service_description"] ?? "") ?></textarea>

        <label>Icon Name</label>

        <input type="text"
               name="icon"
               value="<?= e($editService["icon"] ?? "code") ?>">

        <?php if ($editService): ?>

            <button type="submit" name="update_service">
                Update Service
            </button>

            <a href="services.php">Cancel</a>

        <?php else: ?>

            <button type="submit" name="add_service">
                Add Service
            </button>

        <?php endif; ?>

    </form>

    <hr>

    <h2>All Services</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Service Title</th>
                <th>Description</th>
                <th>Icon</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($services) > 0): ?>

            <?php foreach ($services as $service): ?>

                <tr>
                    <td><?= e($service["id"]) ?></td>

                    <td><?= e($service["service_title"]) ?></td>

                    <td><?= e($service["service_description"]) ?></td>

                    <td><?= e($service["icon"]) ?></td>

                    <td>
                        <a href="services.php?edit=<?= e($service["id"]) ?>">
                            Edit
                        </a>

                        <form method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Delete this service?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= e($service["id"]) ?>">

                            <button type="submit" name="delete_service">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5">No services found.</td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
