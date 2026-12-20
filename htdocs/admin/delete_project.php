<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: projects.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: projects.php");
    exit;
}

$stmt = $conn->prepare("SELECT image FROM projects WHERE id = :id");
$stmt->execute([":id" => $id]);
$project = $stmt->fetch();

if ($project) {
    $stmt = $conn->prepare("DELETE FROM projects WHERE id = :id");
    $stmt->execute([":id" => $id]);

    $image = $project["image"];
    $prefix = "assets/images/";

    if (
        $image &&
        strpos($image, $prefix) === 0 &&
        basename($image) === substr($image, strlen($prefix))
    ) {
        $imageFile = dirname(__DIR__) . "/" . str_replace("/", DIRECTORY_SEPARATOR, $image);
        if (is_file($imageFile)) {
            unlink($imageFile);
        }
    }
}

header("Location: projects.php");
exit;
