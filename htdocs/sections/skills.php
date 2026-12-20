<?php
require_once __DIR__ . "/../config/database.php";

$stmt = $pdo->query(
    "SELECT * FROM skills ORDER BY category ASC, skill_name ASC"
);

$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

function skillEscape($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<section id="skills" class="skills-section">

    <div class="section-title">
        <h2>My <span>Skills</span></h2>
        <p>My technical skills and areas of knowledge.</p>
    </div>

    <div class="skills-container">

        <?php if (!empty($skills)): ?>

            <?php foreach ($skills as $skill): ?>

                <div class="skill-item">

                    <div class="skill-info">

                        <h3>
                            <?= skillEscape($skill["skill_name"]) ?>
                        </h3>

                        <span>
                            <?= (int)$skill["skill_level"] ?>%
                        </span>

                    </div>

                    <div class="skill-bar">

                        <div class="skill-progress"
                             style="width: <?= (int)$skill["skill_level"] ?>%;">
                        </div>

                    </div>

                    <small>
                        <?= skillEscape($skill["category"]) ?>
                    </small>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No skills have been added yet.</p>

        <?php endif; ?>

    </div>

</section>
