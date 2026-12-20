<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/social_links.php";

$stmt = $pdo->query("SELECT * FROM portfolio_settings LIMIT 1");
$home = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$home) {
    $home = [
        "full_name" => "Desalegn milsha",
        "professional_title" => "IT Student | Web Developer",
        "introduction" => "Welcome to my personal portfolio.",
        "profile_image" => "profile.png",
        "cv_file" => "my-cv.pdf",
        "email" => "",
        "github_url" => "",
        "linkedin_url" => "",
        "telegram_url" => "",
        "tiktok_url" => ""
    ];
}

function homeEscape($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

$socialUrls = [];
foreach ([
    "github" => "github_url",
    "linkedin" => "linkedin_url",
    "telegram" => "telegram_url",
    "tiktok" => "tiktok_url"
] as $platform => $field) {
    $socialUrls[$field] = normalizePortfolioSocialUrl($home[$field] ?? "", $platform);
}
?>

<section id="home" class="home">

    <div class="home-content">

        <h3>Hello, I am</h3>

        <h1><?= homeEscape($home["full_name"]) ?></h1>

        <h2><?= homeEscape($home["professional_title"]) ?></h2>

        <p><?= nl2br(homeEscape($home["introduction"])) ?></p>

        <div class="home-buttons">

            <a href="#contact" class="btn">
                Contact Me
            </a>

            <a href="assets/cv/<?= rawurlencode(basename($home["cv_file"])) ?>"
               class="btn btn-outline"
               target="_blank">
                Download CV
            </a>

        </div>

        <div class="social-links">
            <?php if (!empty($socialUrls["github_url"])): ?>
                <a href="<?= homeEscape($socialUrls["github_url"]) ?>"
                   target="_blank" rel="noopener noreferrer">GitHub</a>
            <?php endif; ?>

            <?php if (!empty($socialUrls["linkedin_url"])): ?>
                <a href="<?= homeEscape($socialUrls["linkedin_url"]) ?>"
                   target="_blank" rel="noopener noreferrer">LinkedIn</a>
            <?php endif; ?>

            <?php if (!empty($socialUrls["telegram_url"])): ?>
                <a href="<?= homeEscape($socialUrls["telegram_url"]) ?>"
                   target="_blank" rel="noopener noreferrer">Telegram</a>
            <?php endif; ?>

            <?php if (!empty($socialUrls["tiktok_url"])): ?>
                <a href="<?= homeEscape($socialUrls["tiktok_url"]) ?>"
                   target="_blank" rel="noopener noreferrer">TikTok</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="home-image">

        <img src="assets/images/<?= rawurlencode(basename($home["profile_image"])) ?>"
             alt="Profile photo">

    </div>

</section>
