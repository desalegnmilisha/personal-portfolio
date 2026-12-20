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

// ADD SKILL
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["add_skill"])) {

    $skill_name = trim($_POST["skill_name"]);
    $skill_level = (int)$_POST["skill_level"];
    $category = trim($_POST["category"]);

    if ($skill_name === "" || $skill_level < 0 || $skill_level > 100) {
        $message = "Please enter valid skill information.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO skills (skill_name, skill_level, category)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$skill_name, $skill_level, $category]);

        header("Location: skills.php?success=added");
        exit();
    }
}

// UPDATE SKILL
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["update_skill"])) {

    $id = (int)$_POST["id"];
    $skill_name = trim($_POST["skill_name"]);
    $skill_level = (int)$_POST["skill_level"];
    $category = trim($_POST["category"]);

    if ($id <= 0 || $skill_name === "" ||
        $skill_level < 0 || $skill_level > 100) {

        $message = "Please enter valid skill information.";

    } else {

        $stmt = $pdo->prepare(
            "UPDATE skills
             SET skill_name = ?, skill_level = ?, category = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $skill_name,
            $skill_level,
            $category,
            $id
        ]);

        header("Location: skills.php?success=updated");
        exit();
    }
}

// DELETE SKILL
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["delete_skill"])) {

    $id = (int)$_POST["id"];

    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: skills.php?success=deleted");
    exit();
}

// FETCH SKILLS
$stmt = $pdo->query("SELECT * FROM skills ORDER BY id DESC");
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

// FETCH SKILL FOR EDITING
$editSkill = null;

if (isset($_GET["edit"])) {
    $editId = (int)$_GET["edit"];

    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([$editId]);

    $editSkill = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Skills Management</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-container">

    <h1>Skills Management</h1>

    <?php if (isset($_GET["success"])): ?>
        <p style="color:green;">
            Skill <?= e($_GET["success"]) ?> successfully!
        </p>
    <?php endif; ?>

    <?php if ($message !== ""): ?>
        <p style="color:red;"><?= e($message) ?></p>
    <?php endif; ?>

    <!-- ADD OR EDIT SKILL FORM -->

    <h2><?= $editSkill ? "Edit Skill" : "Add New Skill" ?></h2>

    <form method="POST">

        <?php if ($editSkill): ?>
            <input type="hidden" name="id"
                   value="<?= e($editSkill["id"]) ?>">
        <?php endif; ?>

        <label>Skill Name</label>

        <input type="text"
               name="skill_name"
               value="<?= e($editSkill["skill_name"] ?? "") ?>"
               maxlength="100"
               required>

        <label>Skill Level (0 - 100)</label>

        <input type="number"
               name="skill_level"
               min="0"
               max="100"
               value="<?= e($editSkill["skill_level"] ?? 50) ?>"
               required>

        <label>Category</label>

        <input type="text"
               name="category"
               value="<?= e($editSkill["category"] ?? "Technical") ?>"
               maxlength="100"
               required>

        <?php if ($editSkill): ?>

            <button type="submit" name="update_skill">
                Update Skill
            </button>

            <a href="skills.php">Cancel Edit</a>

        <?php else: ?>

            <button type="submit" name="add_skill">
                Add Skill
            </button>

        <?php endif; ?>

    </form>

    <hr>

    <!-- SKILLS TABLE -->

    <h2>All Skills</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Skill Name</th>
                <th>Level</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($skills) > 0): ?>

            <?php foreach ($skills as $skill): ?>

                <tr>
                    <td><?= e($skill["id"]) ?></td>

                    <td><?= e($skill["skill_name"]) ?></td>

                    <td><?= e($skill["skill_level"]) ?>%</td>

                    <td><?= e($skill["category"]) ?></td>

                    <td>
                        <a href="skills.php?edit=<?= e($skill["id"]) ?>">
                            Edit
                        </a>

                        <form method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Delete this skill?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= e($skill["id"]) ?>">

                            <button type="submit" name="delete_skill">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5">No skills found.</td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
