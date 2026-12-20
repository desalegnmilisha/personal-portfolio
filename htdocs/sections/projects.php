<?php

require_once __DIR__ . "/../config/database.php";

$stmt = $conn->query(
    "SELECT * FROM projects ORDER BY created_at DESC"
);

$projects = $stmt->fetchAll();

?>

<section class="projects" id="projects">

    <h2>My <span>Projects</span></h2>

    <div class="projects-container">

        <?php if (count($projects) > 0): ?>

            <?php foreach ($projects as $project): ?>

                <div class="project-card">

                    <?php
                    $demoUrl = $project["demo_url"] ?? "";
                    if ($demoUrl === "") {
                        $demoUrl = $project["project_url"] ?? "";
                    }
                    ?>

                    <?php if (!empty($project["image"])): ?>

                        <img
                            src="<?= htmlspecialchars($project["image"]) ?>"
                            alt="<?= htmlspecialchars($project["title"]) ?>">

                    <?php endif; ?>

                    <div class="project-content">

                        <?php if (!empty($project["category"] ?? "")): ?>
                            <p class="project-category">
                                <?= htmlspecialchars($project["category"], ENT_QUOTES, "UTF-8") ?>
                            </p>
                        <?php endif; ?>

                        <h3>
                            <?= htmlspecialchars($project["title"]) ?>
                        </h3>

                        <p>
                            <?= nl2br(htmlspecialchars($project["description"])) ?>
                        </p>

                        <h4>Technologies:</h4>

                        <p>
                            <?= htmlspecialchars($project["technologies"]) ?>
                        </p>

                        <?php if (!empty($project["github_url"] ?? "") || $demoUrl !== ""): ?>
                            <div class="project-links">
                                <?php if (!empty($project["github_url"] ?? "")): ?>
                                    <a href="<?= htmlspecialchars($project["github_url"], ENT_QUOTES, "UTF-8") ?>"
                                       target="_blank" rel="noopener noreferrer" class="btn">
                                        GitHub
                                    </a>
                                <?php endif; ?>

                                <?php if ($demoUrl !== ""): ?>
                                    <a href="<?= htmlspecialchars($demoUrl, ENT_QUOTES, "UTF-8") ?>"
                                       target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                                        Live Demo
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="no-projects">
                No projects available yet.
            </p>

        <?php endif; ?>

    </div>

</section>
