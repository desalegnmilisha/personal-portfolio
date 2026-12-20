<?php
require_once __DIR__ . "/../config/database.php";

$stmt = $pdo->query("SELECT * FROM portfolio_settings LIMIT 1");
$about = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$about) {
    $about = [
        "full_name" => "Your Name",
        "professional_title" => "IT Student & Software Developer",
        "introduction" => "Welcome to my personal portfolio.",
        "about_text" => "",
        "profile_image" => "profile.png"
    ];
}

$aboutText = trim((string) ($about["about_text"] ?? ""));
if ($aboutText === "") {
    $aboutText = $about["introduction"] ?? "";
}

function aboutEscape($value) {
    return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<section class="about" id="about">

    <h2>About <span><?= aboutEscape($about["full_name"]) ?></span></h2>

    <div class="about-container">

        <div class="about-image">
            <img src="assets/images/<?= rawurlencode(basename($about["profile_image"] ?? "profile.png")) ?>"
                 alt="<?= aboutEscape($about["full_name"]) ?>">
        </div>

        <div class="about-content">

            <h3><?= aboutEscape($about["professional_title"]) ?></h3>

            <p><?= nl2br(aboutEscape($aboutText)) ?></p>

            <a href="#projects" class="btn">
                View My Projects
            </a>

        </div>

    </div>

</section>
