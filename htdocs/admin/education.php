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

// ADD EDUCATION
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["add_education"])) {

    $institution = trim($_POST["institution"]);
    $degree = trim($_POST["degree"]);
    $department = trim($_POST["department"]);
    $start_year = (int)$_POST["start_year"];
    $graduation_year = (int)$_POST["graduation_year"];
    $description = trim($_POST["description"]);

    if ($institution === "" || $degree === "" ||
        $department === "" || $start_year <= 0 ||
        $graduation_year < $start_year) {

        $message = "Please enter valid education information.";

    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO education
            (institution, degree, department, start_year,
             graduation_year, description)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $institution,
            $degree,
            $department,
            $start_year,
            $graduation_year,
            $description
        ]);

        header("Location: education.php?success=added");
        exit();
    }
}

// UPDATE EDUCATION
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["update_education"])) {

    $id = (int)$_POST["id"];
    $institution = trim($_POST["institution"]);
    $degree = trim($_POST["degree"]);
    $department = trim($_POST["department"]);
    $start_year = (int)$_POST["start_year"];
    $graduation_year = (int)$_POST["graduation_year"];
    $description = trim($_POST["description"]);

    if ($id <= 0 || $institution === "" ||
        $degree === "" || $department === "" ||
        $start_year <= 0 ||
        $graduation_year < $start_year) {

        $message = "Please enter valid education information.";

    } else {

        $stmt = $pdo->prepare(
            "UPDATE education SET
            institution = ?,
            degree = ?,
            department = ?,
            start_year = ?,
            graduation_year = ?,
            description = ?
            WHERE id = ?"
        );

        $stmt->execute([
            $institution,
            $degree,
            $department,
            $start_year,
            $graduation_year,
            $description,
            $id
        ]);

        header("Location: education.php?success=updated");
        exit();
    }
}

// DELETE EDUCATION
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["delete_education"])) {

    $id = (int)$_POST["id"];

    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM education WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: education.php?success=deleted");
    exit();
}

// FETCH EDUCATION RECORDS
$stmt = $pdo->query(
    "SELECT * FROM education ORDER BY start_year DESC"
);

$educationList = $stmt->fetchAll(PDO::FETCH_ASSOC);

// FETCH RECORD TO EDIT
$editEducation = null;

if (isset($_GET["edit"])) {

    $editId = (int)$_GET["edit"];

    $stmt = $pdo->prepare("SELECT * FROM education WHERE id = ?");
    $stmt->execute([$editId]);

    $editEducation = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Education Management</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-container">

    <h1>Education Management</h1>

    <?php if (isset($_GET["success"])): ?>
        <p style="color:green;">
            Education <?= e($_GET["success"]) ?> successfully!
        </p>
    <?php endif; ?>

    <?php if ($message !== ""): ?>
        <p style="color:red;"><?= e($message) ?></p>
    <?php endif; ?>

    <h2><?= $editEducation ? "Edit Education" : "Add Education" ?></h2>

    <form method="POST">

        <?php if ($editEducation): ?>
            <input type="hidden" name="id"
                   value="<?= e($editEducation["id"]) ?>">
        <?php endif; ?>

        <label>Institution / University</label>

        <input type="text"
               name="institution"
               value="<?= e($editEducation["institution"] ?? "") ?>"
               required>

        <label>Degree</label>

        <input type="text"
               name="degree"
               value="<?= e($editEducation["degree"] ?? "Bachelor Degree") ?>"
               required>

        <label>Department</label>

        <input type="text"
               name="department"
        value="<?= e($editEducation["department"] ?? "IT") ?>"
               required>

        <label>Start Year (E.C.)</label>

        <input type="number"
               name="start_year"
               min="1900"
               max="2100"
               value="<?= e($editEducation["start_year"] ?? 2016) ?>"
               required>

        <label>Graduation Year</label>

        <input type="number"
               name="graduation_year"
               min="1900"
               max="2100"
               value="<?= e($editEducation["graduation_year"] ?? 2019) ?>"
               required>

        <label>Description</label>

        <textarea name="description" rows="4"><?= e($editEducation["description"] ?? "Graduated in IT in 2019.") ?></textarea>

        <?php if ($editEducation): ?>

            <button type="submit" name="update_education">
                Update Education
            </button>

            <a href="education.php">Cancel</a>

        <?php else: ?>

            <button type="submit" name="add_education">
                Add Education
            </button>

        <?php endif; ?>

    </form>

    <hr>

    <h2>Education Records</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Institution</th>
                <th>Degree</th>
                <th>Department</th>
                <th>Period</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($educationList) > 0): ?>

            <?php foreach ($educationList as $edu): ?>

                <tr>

                    <td><?= e($edu["id"]) ?></td>

                    <td><?= e($edu["institution"]) ?></td>

                    <td><?= e($edu["degree"]) ?></td>

                    <td><?= e($edu["department"]) ?></td>

                    <td>
                        <?= e($edu["start_year"]) ?> -
                        <?= e($edu["graduation_year"]) ?>
                    </td>

                    <td>

                        <a href="education.php?edit=<?= e($edu["id"]) ?>">
                            Edit
                        </a>

                        <form method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Delete this education record?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= e($edu["id"]) ?>">

                            <button type="submit"
                                    name="delete_education">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="6">No education records found.</td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
