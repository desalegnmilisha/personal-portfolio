<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once dirname(__DIR__) . "/config/database.php";
require_once dirname(__DIR__) . "/includes/project_schema.php";

ensureProjectMetadataColumns($pdo);

if (empty($_SESSION["add_project_csrf"])) {
    $_SESSION["add_project_csrf"] = bin2hex(random_bytes(32));
}

function projectPageEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

$form = [
    "title" => "",
    "category" => "",
    "description" => "",
    "technologies" => "",
    "github_url" => "",
    "demo_url" => ""
];
$errors = [];
$uploadPath = null;
$uploadedFilePath = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($form as $field => $default) {
        $postedValue = $_POST[$field] ?? "";
        $form[$field] = is_string($postedValue) ? trim($postedValue) : "";
    }

    $submittedToken = $_POST["csrf_token"] ?? "";
    if (
        !is_string($submittedToken)
        || !hash_equals($_SESSION["add_project_csrf"], $submittedToken)
    ) {
        $errors[] = "Your form session expired. Please reload the page and try again.";
    }

    if ($form["title"] === "") {
        $errors[] = "Project title is required.";
    } elseif (strlen($form["title"]) > 150) {
        $errors[] = "Project title must be 150 characters or fewer.";
    }

    if ($form["category"] === "") {
        $errors[] = "Project category is required.";
    } elseif (strlen($form["category"]) > 100) {
        $errors[] = "Project category must be 100 characters or fewer.";
    }

    if ($form["description"] === "") {
        $errors[] = "Project description is required.";
    } elseif (strlen($form["description"]) > 10000) {
        $errors[] = "Project description must be 10,000 characters or fewer.";
    }

    if ($form["technologies"] === "") {
        $errors[] = "Technologies used is required.";
    } elseif (strlen($form["technologies"]) > 255) {
        $errors[] = "Technologies must be 255 characters or fewer.";
    }

    if (!isValidProjectLinkUrl($form["github_url"])) {
        $errors[] = "Enter a valid GitHub repository URL.";
    }

    if (!isValidProjectLinkUrl($form["demo_url"])) {
        $errors[] = "Enter a valid live demo URL.";
    }

    if (!$errors && isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $image = $_FILES["image"];

        if ($image["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "The project image could not be uploaded.";
        } elseif ($image["size"] <= 0 || $image["size"] > 5 * 1024 * 1024) {
            $errors[] = "Choose an image that is 5 MB or smaller.";
        } elseif (!is_uploaded_file($image["tmp_name"])) {
            $errors[] = "The uploaded image could not be verified.";
        } elseif (!class_exists("finfo")) {
            $errors[] = "Image validation is unavailable on this server.";
        } else {
            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo->file($image["tmp_name"]);
            $imageDetails = @getimagesize($image["tmp_name"]);
            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            if (
                !isset($allowedTypes[$mimeType])
                || $imageDetails === false
                || ($imageDetails["mime"] ?? "") !== $mimeType
            ) {
                $errors[] = "Only valid JPG, PNG, or WebP images are allowed.";
            } else {
                $uploadDirectory = dirname(__DIR__)
                    . DIRECTORY_SEPARATOR . "assets"
                    . DIRECTORY_SEPARATOR . "images";

                if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
                    $errors[] = "The project image folder is unavailable or not writable.";
                } else {
                    $fileName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mimeType];
                    $uploadedFilePath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;

                    if (move_uploaded_file($image["tmp_name"], $uploadedFilePath)) {
                        $uploadPath = "assets/images/" . $fileName;
                    } else {
                        $uploadedFilePath = null;
                        $errors[] = "The project image could not be saved.";
                    }
                }
            }
        }
    }

    if (!$errors) {
        $demoUrl = $form["demo_url"] !== "" ? $form["demo_url"] : null;
        $githubUrl = $form["github_url"] !== "" ? $form["github_url"] : null;

        try {
            $statement = $pdo->prepare(
                "INSERT INTO projects
                    (title, category, description, technologies, image,
                     project_url, github_url, demo_url)
                 VALUES
                    (:title, :category, :description, :technologies, :image,
                     :project_url, :github_url, :demo_url)"
            );
            $statement->execute([
                ":title" => $form["title"],
                ":category" => $form["category"],
                ":description" => $form["description"],
                ":technologies" => $form["technologies"],
                ":image" => $uploadPath,
                ":project_url" => $demoUrl,
                ":github_url" => $githubUrl,
                ":demo_url" => $demoUrl
            ]);

            $_SESSION["add_project_csrf"] = bin2hex(random_bytes(32));
            header("Location: add_project.php?success=1");
            exit;
        } catch (PDOException $exception) {
            if ($uploadedFilePath !== null && is_file($uploadedFilePath)) {
                unlink($uploadedFilePath);
            }

            error_log("Could not save portfolio project: " . $exception->getMessage());
            $errors[] = "The project could not be saved. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Project | Portfolio Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/add-project.css">
</head>
<body>
    <main class="project-page">
        <header class="project-page-header">
            <a href="projects.php">&larr; Back to projects</a>
            <h1>Add a project</h1>
            <p>Add the project details, image, and links you want visitors to see in your portfolio.</p>
        </header>

        <?php if (isset($_GET["success"])): ?>
            <div class="form-message form-message--success" role="status">
                Project saved successfully.
            </div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="form-message form-message--error" role="alert">
                <strong>Please review the following:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= projectPageEscape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="project-form" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token"
                   value="<?= projectPageEscape($_SESSION["add_project_csrf"]) ?>">

            <section class="project-form-section" aria-labelledby="project-info-heading">
                <h2 id="project-info-heading">Project information</h2>
                <p class="section-description">Tell visitors what the project is and how it was built.</p>

                <div class="project-form-grid">
                    <div class="form-field">
                        <label for="title">Project title <span class="required-mark">*</span></label>
                        <input id="title" name="title" type="text" maxlength="150"
                               value="<?= projectPageEscape($form["title"]) ?>"
                               autocomplete="off" required>
                    </div>

                    <div class="form-field">
                        <label for="category">Project category <span class="required-mark">*</span></label>
                        <input id="category" name="category" type="text" maxlength="100"
                               placeholder="Web Development, Mobile App, Design..."
                               value="<?= projectPageEscape($form["category"]) ?>" required>
                    </div>

                    <div class="form-field form-field--full">
                        <label for="description">Project description <span class="required-mark">*</span></label>
                        <textarea id="description" name="description" rows="6"
                                  maxlength="10000" required><?= projectPageEscape($form["description"]) ?></textarea>
                    </div>

                    <div class="form-field form-field--full">
                        <label for="technologies">Technologies used <span class="required-mark">*</span></label>
                        <input id="technologies" name="technologies" type="text" maxlength="255"
                               placeholder="PHP, MySQL, JavaScript, CSS"
                               value="<?= projectPageEscape($form["technologies"]) ?>" required>
                        <small class="field-help">Separate technologies with commas.</small>
                    </div>
                </div>
            </section>

            <section class="project-form-section" aria-labelledby="project-image-heading">
                <h2 id="project-image-heading">Project image</h2>
                <p class="section-description">Upload a screenshot or image to show with the project.</p>

                <div class="form-field">
                    <label for="image">Screenshot or image</label>
                    <input id="image" name="image" type="file"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <small class="field-help" id="image-help">JPG, PNG, or WebP. Maximum file size: 5 MB.</small>
                    <div class="image-preview" id="image-preview-container" hidden>
                        <img id="image-preview" src="" alt="Selected project image preview">
                        <p id="image-preview-name"></p>
                    </div>
                </div>
            </section>

            <section class="project-form-section" aria-labelledby="project-links-heading">
                <h2 id="project-links-heading">Project links</h2>
                <p class="section-description">Add a repository and/or a live version. These links are optional.</p>

                <div class="project-form-grid">
                    <div class="form-field">
                        <label for="github_url">GitHub repository URL</label>
                        <input id="github_url" name="github_url" type="url" maxlength="255"
                               placeholder="https://github.com/username/project"
                               value="<?= projectPageEscape($form["github_url"]) ?>">
                    </div>

                    <div class="form-field">
                        <label for="demo_url">Live demo URL</label>
                        <input id="demo_url" name="demo_url" type="url" maxlength="255"
                               placeholder="https://example.com"
                               value="<?= projectPageEscape($form["demo_url"]) ?>">
                    </div>
                </div>
            </section>

            <div class="form-actions">
                <button class="form-button form-button--primary" type="submit">Save project</button>
                <button class="form-button form-button--secondary" type="button" id="clear-project-form">
                    Clear form
                </button>
            </div>
        </form>
    </main>

    <script src="../assets/js/add-project.js"></script>
</body>
</html>
