<?php
session_start();

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Connect to database
require_once dirname(__DIR__) . "/config/database.php";
require_once dirname(__DIR__) . "/includes/social_links.php";

$message = "";
$errors = [];

// Add these fields to databases created before Telegram and TikTok were added.
$settingsColumns = $pdo->query("SHOW COLUMNS FROM portfolio_settings")
    ->fetchAll(PDO::FETCH_COLUMN);

foreach (["telegram_url", "tiktok_url"] as $column) {
    if (!in_array($column, $settingsColumns, true)) {
        $pdo->exec(
            "ALTER TABLE portfolio_settings
             ADD COLUMN " . $column . " VARCHAR(255) NOT NULL DEFAULT ''"
        );
    }
}

if (!in_array("about_text", $settingsColumns, true)) {
    $pdo->exec("ALTER TABLE portfolio_settings ADD COLUMN about_text TEXT NULL AFTER introduction");

    $legacyAboutText = "I am an Information Technology student passionate about software development, web development, and database systems. I enjoy solving real-world problems through technology and creating innovative applications. My goal is to become a professional software developer and contribute to technological development.";
    $stmt = $pdo->prepare(
        "UPDATE portfolio_settings
         SET about_text = ?
         WHERE about_text IS NULL"
    );
    $stmt->execute([$legacyAboutText]);
}

// Get current portfolio settings
$stmt = $pdo->query("SELECT * FROM portfolio_settings LIMIT 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

// Process form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect form data safely
    $full_name = trim($_POST["full_name"] ?? "");
    $professional_title = trim($_POST["professional_title"] ?? "");
    $introduction = trim($_POST["introduction"] ?? "");
    $about_text = trim($_POST["about_text"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if (strlen($about_text) > 10000) {
        $errors[] = "About Me text must be 10,000 characters or fewer.";
    }

    $socialValues = [];
    foreach ([
        "github" => "github_url",
        "linkedin" => "linkedin_url",
        "telegram" => "telegram_url",
        "tiktok" => "tiktok_url"
    ] as $platform => $field) {
        $submittedUrl = trim($_POST[$field] ?? "");
        $normalizedUrl = normalizePortfolioSocialUrl($submittedUrl, $platform);

        if ($submittedUrl !== "" && $normalizedUrl === null) {
            $errors[] = "Enter a valid " . ucfirst($platform) . " profile URL or username.";
        }

        $socialValues[$field] = $normalizedUrl ?? $submittedUrl;
    }

    // Update existing settings only when all profile links are valid.
    if (!$errors && $settings) {

        $sql = "UPDATE portfolio_settings SET
                    full_name = ?,
                    professional_title = ?,
                    introduction = ?,
                    about_text = ?,
                    email = ?,
                    github_url = ?,
                    linkedin_url = ?,
                    telegram_url = ?,
                    tiktok_url = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $full_name,
            $professional_title,
            $introduction,
            $about_text,
            $email,
            $socialValues["github_url"],
            $socialValues["linkedin_url"],
            $socialValues["telegram_url"],
            $socialValues["tiktok_url"],
            $settings["id"]
        ]);

    } elseif (!$errors) {

        // Insert new settings
        $sql = "INSERT INTO portfolio_settings
                (
                    full_name,
                    professional_title,
                    introduction,
                    about_text,
                    email,
                    github_url,
                    linkedin_url,
                    telegram_url,
                    tiktok_url
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $full_name,
            $professional_title,
            $introduction,
            $about_text,
            $email,
            $socialValues["github_url"],
            $socialValues["linkedin_url"],
            $socialValues["telegram_url"],
            $socialValues["tiktok_url"]
        ]);
    }

    if (!$errors) {
        // Redirect after saving
        header("Location: settings.php?success=1");
        exit();
    }
}

// Load updated settings
$stmt = $pdo->query("SELECT * FROM portfolio_settings LIMIT 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

// Escape output
function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portfolio Settings</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-container">

    <h1>Portfolio Settings</h1>

    <?php if (isset($_GET["success"])): ?>
        <p style="color: green;">
            Settings updated successfully!
        </p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="POST" action="">

        <label for="full_name">Full Name</label>
        <input
            type="text"
            name="full_name"
            id="full_name"
            value="<?= e($settings["full_name"] ?? "") ?>"
            required
        >

        <label for="professional_title">Professional Title</label>
        <input
            type="text"
            name="professional_title"
            id="professional_title"
            value="<?= e($settings["professional_title"] ?? "") ?>"
            required
        >

        <label for="introduction">Introduction</label>
        <textarea
            name="introduction"
            id="introduction"
            required
        ><?= e($settings["introduction"] ?? "") ?></textarea>

        <label for="about_text">About Me</label>
        <textarea
            name="about_text"
            id="about_text"
            rows="6"
            maxlength="10000"
        ><?= e($_POST["about_text"] ?? $settings["about_text"] ?? $settings["introduction"] ?? "") ?></textarea>

        <label for="email">Email</label>
        <input
            type="email"
            name="email"
            id="email"
            value="<?= e($settings["email"] ?? "") ?>"
        >

        <h2>Social Media Links</h2>

        <div class="form-group">
            <label for="github_url">GitHub Profile</label>
            <input
                type="text"
                name="github_url"
                id="github_url"
                autocomplete="url"
                placeholder="yourusername or https://github.com/yourusername"
                value="<?= e($_POST["github_url"] ?? normalizePortfolioSocialUrl($settings["github_url"] ?? "", "github") ?? "") ?>"
            >
        </div>

        <div class="form-group">
            <label for="linkedin_url">LinkedIn Profile</label>
            <input
                type="text"
                name="linkedin_url"
                id="linkedin_url"
                autocomplete="url"
                placeholder="yourname or https://www.linkedin.com/in/yourname"
                value="<?= e($_POST["linkedin_url"] ?? normalizePortfolioSocialUrl($settings["linkedin_url"] ?? "", "linkedin") ?? "") ?>"
            >
        </div>

        <div class="form-group">
            <label for="telegram_url">Telegram Profile</label>
            <input
                type="text"
                name="telegram_url"
                id="telegram_url"
                autocomplete="url"
                placeholder="@yourusername or https://t.me/yourusername"
                value="<?= e($_POST["telegram_url"] ?? normalizePortfolioSocialUrl($settings["telegram_url"] ?? "", "telegram") ?? "") ?>"
            >
        </div>

        <div class="form-group">
            <label for="tiktok_url">TikTok Profile</label>
            <input
                type="text"
                name="tiktok_url"
                id="tiktok_url"
                autocomplete="url"
                placeholder="@yourusername or https://www.tiktok.com/@yourusername"
                value="<?= e($_POST["tiktok_url"] ?? normalizePortfolioSocialUrl($settings["tiktok_url"] ?? "", "tiktok") ?? "") ?>"
            >
        </div>

        <button type="submit">
            Save Settings
        </button>

    </form>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

    <br><br>

    <a href="upload_profile.php">
        Upload Profile Image and CV
    </a>

</div>

</body>
</html>
