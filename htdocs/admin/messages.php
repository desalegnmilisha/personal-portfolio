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

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

// MARK READ / UNREAD
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["change_status"])) {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        exit("Invalid request.");
    }

    $id = (int)($_POST["id"] ?? 0);
    $status = $_POST["status"] ?? "";

    if ($id > 0 && in_array($status, ["read", "unread"], true)) {
        $stmt = $pdo->prepare(
            "UPDATE contact_messages SET status = ? WHERE id = ?"
        );

        $stmt->execute([$status, $id]);
    }

    header("Location: messages.php");
    exit();
}

// DELETE MESSAGE
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["delete_message"])) {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        exit("Invalid request.");
    }

    $id = (int)($_POST["id"] ?? 0);

    if ($id > 0) {
        $stmt = $pdo->prepare(
            "DELETE FROM contact_messages WHERE id = ?"
        );

        $stmt->execute([$id]);
    }

    header("Location: messages.php");
    exit();
}

// GET ALL MESSAGES
$stmt = $pdo->query(
    "SELECT * FROM contact_messages ORDER BY created_at DESC"
);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Messages</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-container">

    <h1>Contact Messages</h1>

    <p>Total Messages: <?= count($messages) ?></p>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if (!empty($messages)): ?>

            <?php foreach ($messages as $msg): ?>

                <tr>

                    <td><?= e($msg["id"]) ?></td>

                    <td><?= e($msg["name"]) ?></td>

                    <td><?= e($msg["email"]) ?></td>

                    <td><?= e($msg["subject"] ?? "No subject") ?></td>

                    <td><?= e($msg["created_at"]) ?></td>

                    <td>
                        <?= e($msg["status"] ?? "unread") ?>
                    </td>

                    <td>

                        <details>
                            <summary>Read Message</summary>

                            <p>
                                <?= nl2br(e($msg["message"])) ?>
                            </p>
                        </details>

                        <form method="POST" style="display:inline;">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= e($_SESSION["csrf_token"]) ?>">

                            <input type="hidden"
                                   name="id"
                                   value="<?= e($msg["id"]) ?>">

                            <input type="hidden"
                                   name="status"
                                   value="<?= ($msg["status"] ?? "unread") === "read"
                                       ? "unread" : "read" ?>">

                            <button type="submit" name="change_status">
                                <?= ($msg["status"] ?? "unread") === "read"
                                    ? "Mark Unread" : "Mark Read" ?>
                            </button>

                        </form>

                        <form method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Delete this message?');">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= e($_SESSION["csrf_token"]) ?>">

                            <input type="hidden"
                                   name="id"
                                   value="<?= e($msg["id"]) ?>">

                            <button type="submit" name="delete_message">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">No messages received yet.</td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
