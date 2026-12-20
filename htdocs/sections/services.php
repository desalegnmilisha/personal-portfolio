<?php
require_once __DIR__ . "/../config/database.php";

$stmt = $pdo->query("SELECT * FROM services ORDER BY id ASC");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

function serviceEscape($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<section id="services" class="services-section">

    <div class="section-title">
        <h2>My <span>Services</span></h2>
        <p>What I can help you with.</p>
    </div>

    <div class="services-container">

        <?php foreach ($services as $service): ?>

            <div class="service-card">

                <div class="service-icon">
                    <i class="fa-solid fa-code"></i>
                </div>

                <h3>
                    <?= serviceEscape($service["service_title"]) ?>
                </h3>

                <p>
                    <?= serviceEscape($service["service_description"]) ?>
                </p>

            </div>

        <?php endforeach; ?>

        <?php if (empty($services)): ?>
            <p>No services have been added yet.</p>
        <?php endif; ?>

    </div>

</section>
