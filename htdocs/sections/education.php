<?php
require_once __DIR__ . "/../config/database.php";

$stmt = $pdo->query(
    "SELECT * FROM education ORDER BY start_year DESC"
);

$educationList = $stmt->fetchAll(PDO::FETCH_ASSOC);

function educationEscape($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<section id="education" class="education-section">

    <div class="section-title">
        <h2>My <span>Education</span></h2>
        <p>My academic background and qualifications.</p>
    </div>

    <div class="education-container">

        <?php foreach ($educationList as $edu): ?>

            <div class="education-card">

                <div class="education-year">
                    Starting in <?= educationEscape($edu["start_year"]) ?> E.C.
                </div>

                <h3>
                    <?= educationEscape($edu["degree"]) ?>
                </h3>

                <h4>
                    <?= educationEscape($edu["department"]) ?>
                </h4>

                <h5>
                    <?= educationEscape($edu["institution"]) ?>
                </h5>

                <p>
                    <?= educationEscape($edu["description"]) ?>
                </p>

            </div>

        <?php endforeach; ?>

    </div>

</section>
