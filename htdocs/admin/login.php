<?php
session_start();

require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username !== "" && $password !== "") {

        $sql = "SELECT id, username, password
                FROM admins
                WHERE username = :username";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":username" => $username
        ]);

        $admin = $stmt->fetch();

        if ($admin && password_verify(
            $password,
            $admin["password"]
        )) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            header("Location: dashboard.php");
            exit;

        } else {

            $error = "Invalid username or password.";

        }

    } else {

        $error = "Please enter username and password.";

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Dynamic Portfolio</title>

    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<body>

<div class="login-container">

    <div class="login-card">

        <div class="login-header">
            <h2>Admin Login</h2>
            <p>Welcome back! Login to manage your portfolio.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="login-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="login-form">

            <div class="form-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    required
                    autocomplete="username"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="show-password"
                        id="togglePassword"
                    >
                        Show
                    </button>
                </div>
            </div>

            <button type="submit" class="login-button">
                Login
            </button>

        </form>

        <div class="login-footer">
            <p>Dynamic Portfolio Admin Panel</p>
        </div>

    </div>

</div>

<script>
const passwordInput = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");

togglePassword.addEventListener("click", function () {

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        togglePassword.textContent = "Hide";
    } else {
        passwordInput.type = "password";
        togglePassword.textContent = "Show";
    }

});
</script>

</body>
</html>


