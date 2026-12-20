<?php

require_once "../config/database.php";

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php#contact");
    exit;
}

// Get form data
$full_name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

// Validate inputs
if (
    $full_name === "" ||
    $email === "" ||
    $subject === "" ||
    $message === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($full_name) > 100 ||
    strlen($email) > 150 ||
    strlen($subject) > 200
) {
    header("Location: ../index.php?status=error#contact");
    exit;
}

try {

    // Prepare SQL query
    $sql = "INSERT INTO contact_messages
            (full_name, email, subject, message)
            VALUES (:full_name, :email, :subject, :message)";

    $stmt = $conn->prepare($sql);

    // Bind values and execute
    $stmt->execute([
        ":full_name" => $full_name,
        ":email" => $email,
        ":subject" => $subject,
        ":message" => $message
    ]);

    // Redirect after successful submission
    header("Location: ../index.php?status=success#contact");
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    header("Location: ../index.php?status=error#contact");
    exit;

}
?>
