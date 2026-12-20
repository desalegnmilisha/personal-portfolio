<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";
require_once "../includes/project_schema.php";

ensureProjectMetadataColumns($pdo);

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: projects.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = :id");
$stmt->execute([":id" => $id]);

$project = $stmt->fetch();

if (!$project) {
    header("Location: projects.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $technologies = trim($_POST["technologies"] ?? "");
    $github_url = trim($_POST["github_url"] ?? "");
    $demo_url = trim($_POST["demo_url"] ?? "");
    $newImagePath = null;
    $imageError = "";
    $demoUrl = $demo_url !== "" ? $demo_url : null;
    $githubUrl = $github_url !== "" ? $github_url : null;

    if (
        $title === "" ||
        $category === "" ||
        $description === "" ||
        $technologies === ""
    ) {
        $error = "All required fields must be completed.";
    } elseif (strlen($title) > 150 || strlen($category) > 100 || strlen($technologies) > 255) {
        $error = "Please check the length of the title, category, and technologies fields.";
    } elseif (!isValidProjectLinkUrl($github_url)) {
        $error = "Please enter a valid GitHub repository URL.";
    } elseif (!isValidProjectLinkUrl($demo_url)) {
        $error = "Please enter a valid live demo URL.";
    } else {
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
                $imageError = "Image upload failed.";
            } elseif ($_FILES["image"]["size"] <= 0 || $_FILES["image"]["size"] > 5 * 1024 * 1024) {
                $imageError = "Image must be 5MB or smaller.";
            } elseif (!is_uploaded_file($_FILES["image"]["tmp_name"])) {
                $imageError = "The uploaded image could not be verified.";
            } elseif (!class_exists("finfo")) {
                $imageError = "Image validation is unavailable on this server.";
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES["image"]["tmp_name"]);
                $imageDetails = @getimagesize($_FILES["image"]["tmp_name"]);
                $allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];

                if (
                    !isset($allowed[$mime])
                    || $imageDetails === false
                    || ($imageDetails["mime"] ?? "") !== $mime
                ) {
                    $imageError = "Only valid JPG, PNG, or WebP images are allowed.";
                } else {
                    $filename = bin2hex(random_bytes(16)) . "." . $allowed[$mime];
                    $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "assets" . DIRECTORY_SEPARATOR . "images" . DIRECTORY_SEPARATOR;
                    if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
                        $imageError = "The project image folder is unavailable or not writable.";
                    } elseif (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadDir . $filename)) {
                        $newImagePath = "assets/images/" . $filename;
                    } else {
                        $imageError = "Could not save uploaded image.";
                    }
                }
            }
        }

        if ($imageError !== "") {
            $error = $imageError;
        } else {
            $sql = "UPDATE projects
                    SET title = :title,
                        category = :category,
                        description = :description,
                        technologies = :technologies,
                        project_url = :project_url,
                        github_url = :github_url,
                        demo_url = :demo_url";

            $params = [
                ":title" => $title,
                ":category" => $category,
                ":description" => $description,
                ":technologies" => $technologies,
                ":project_url" => $demoUrl,
                ":github_url" => $githubUrl,
                ":demo_url" => $demoUrl,
                ":id" => $id
            ];

            if ($newImagePath !== null) {
                $sql .= ", image = :image";
                $params[":image"] = $newImagePath;
            }

            $sql .= " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            if ($newImagePath !== null && !empty($project["image"])) {
                $oldImage = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $project["image"]);
                if (strpos($project["image"], "assets/images/") === 0 && is_file($oldImage)) {
                    unlink($oldImage);
                }
            }

            header("Location: projects.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="login-container">

    <h2>Edit Project</h2>

    <?php if ($error !== ""): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="text"
               name="title"
               value="<?= htmlspecialchars($project["title"], ENT_QUOTES, "UTF-8") ?>"
               maxlength="150"
               required>

        <input type="text"
               name="category"
               value="<?= htmlspecialchars($project["category"] ?? "", ENT_QUOTES, "UTF-8") ?>"
               maxlength="100"
               placeholder="Project Category"
               required>

        <textarea name="description"
                  required><?= htmlspecialchars($project["description"]) ?></textarea>

        <input type="text"
               name="technologies"
               value="<?= htmlspecialchars($project["technologies"]) ?>"
               maxlength="255"
               required>

        <input type="url"
               name="github_url"
               value="<?= htmlspecialchars($project["github_url"] ?? "", ENT_QUOTES, "UTF-8") ?>"
               placeholder="GitHub repository URL">

        <input type="url"
               name="demo_url"
               value="<?= htmlspecialchars($project["demo_url"] ?? $project["project_url"] ?? "", ENT_QUOTES, "UTF-8") ?>"
               placeholder="Live demo URL">

        <label>Replace Project Image</label>
        <input type="file"
               name="image"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">
            Update Project
        </button>

    </form>

</div>

</body>
</html>
