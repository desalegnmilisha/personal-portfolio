<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$message = "";
$messageType = "";

$stmt = $pdo->query("SELECT * FROM portfolio_settings LIMIT 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$settings) {
    $message = "Please create your portfolio settings first.";
    $messageType = "error";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $settings) {

    // Upload Profile Image
    if (isset($_FILES["profile_image"]) &&
        $_FILES["profile_image"]["error"] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES["profile_image"];

        if ($file["error"] !== UPLOAD_ERR_OK) {
            $message = "Profile image upload failed.";
            $messageType = "error";

        } elseif ($file["size"] > 2 * 1024 * 1024) {
            $message = "Profile image must be less than 2 MB.";
            $messageType = "error";

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file["tmp_name"]);

            $allowedImages = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            if (!isset($allowedImages[$mime])) {
                $message = "Only JPG, PNG, and WEBP images are allowed.";
                $messageType = "error";

            } else {

                $extension = $allowedImages[$mime];
                $newImageName = "profile-" . bin2hex(random_bytes(8))
                                . "." . $extension;

                $uploadPath = "../assets/images/" . $newImageName;

                if (move_uploaded_file($file["tmp_name"], $uploadPath)) {

                    $stmt = $pdo->prepare(
                        "UPDATE portfolio_settings
                         SET profile_image = ?
                         WHERE id = ?"
                    );

                    $stmt->execute([
                        $newImageName,
                        $settings["id"]
                    ]);

                    $message = "Profile image uploaded successfully.";
                    $messageType = "success";

                } else {
                    $message = "Unable to save profile image.";
                    $messageType = "error";
                }
            }
        }
    }

    // Upload CV PDF
    if (isset($_FILES["cv_file"]) &&
        $_FILES["cv_file"]["error"] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES["cv_file"];

        if ($file["error"] !== UPLOAD_ERR_OK) {
            $message = "CV upload failed.";
            $messageType = "error";

        } elseif ($file["size"] > 5 * 1024 * 1024) {
            $message = "CV must be less than 5 MB.";
            $messageType = "error";

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file["tmp_name"]);

            if ($mime !== "application/pdf") {
                $message = "Only PDF files are allowed for the CV.";
                $messageType = "error";

            } else {

                $newCvName = "cv-" . bin2hex(random_bytes(8)) . ".pdf";

                $uploadPath = "../assets/cv/" . $newCvName;

                if (move_uploaded_file($file["tmp_name"], $uploadPath)) {

                    $stmt = $pdo->prepare(
                        "UPDATE portfolio_settings
                         SET cv_file = ?
                         WHERE id = ?"
                    );

                    $stmt->execute([
                        $newCvName,
                        $settings["id"]
                    ]);

                    $message = "CV uploaded successfully.";
                    $messageType = "success";

                } else {
                    $message = "Unable to save CV.";
                    $messageType = "error";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Upload Profile and CV</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-container">

    <h1>Upload Profile Image and CV</h1>

    <?php if ($message !== ""): ?>
        <p style="color: <?= $messageType === "success" ? "green" : "red" ?>;">
            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <?php if ($settings): ?>

        <form method="POST" enctype="multipart/form-data">

            <h2>Profile Image</h2>

            <label>Select Profile Image</label>

            <input type="file"
                   name="profile_image"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            <p>Maximum size: 2 MB</p>

            <hr>

            <h2>CV / Resume</h2>

            <label>Select CV PDF</label>

            <input type="file"
                   name="cv_file"
                   accept=".pdf,application/pdf">

            <p>Maximum size: 5 MB</p>

            <button type="submit">Upload Files</button>

        </form>

    <?php endif; ?>

    <br>

    <a href="settings.php">Back to Settings</a>

    <br><br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
