<?php

$host = "sql307.infinityfree.com";
$dbname = "if0_43698938_web";
$username = "if0_43698938";
$password = "gesalegn1996";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Some files use $conn, others use $pdo
    $conn = $pdo;

} catch (PDOException $e) {

    error_log($e->getMessage());

    exit("Database connection failed.");

}
