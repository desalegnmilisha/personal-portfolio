<?php

function ensureProjectMetadataColumns(PDO $pdo) {
    $existingColumns = $pdo->query("SHOW COLUMNS FROM projects")
        ->fetchAll(PDO::FETCH_COLUMN);

    $newColumns = [
        "category" => "VARCHAR(100) NOT NULL DEFAULT ''",
        "github_url" => "VARCHAR(255) DEFAULT NULL",
        "demo_url" => "VARCHAR(255) DEFAULT NULL"
    ];

    foreach ($newColumns as $column => $definition) {
        if (!in_array($column, $existingColumns, true)) {
            $pdo->exec(
                "ALTER TABLE projects ADD COLUMN " . $column . " " . $definition
            );
        }
    }
}

function isValidProjectLinkUrl($url) {
    if ($url === "") {
        return true;
    }

    if (strlen($url) > 255 || filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }

    $parts = parse_url($url);
    return is_array($parts)
        && in_array(strtolower($parts["scheme"] ?? ""), ["http", "https"], true)
        && !empty($parts["host"]);
}
