
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Personal portfolio showcasing projects, skills, and contact information">
    <title>Desalegn milsha | Degree Student</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar" aria-label="Main navigation">
            <div class="logo">
                <a href="#home" aria-label="IT, home">
                    <svg class="logo-cap" viewBox="0 0 24 24" aria-hidden="true">
                        <path class="logo-cap-board" d="M2 9.2 12 4l10 5.2-10 5.1L2 9.2Z"></path>
                        <path d="M6 11.4v4.1c3.7 2.4 8.3 2.4 12 0v-4.1"></path>
                        <path d="M22 9.2v6"></path>
                        <circle cx="22" cy="16.5" r="1.2"></circle>
                    </svg>
                    <span>IT</span>
                </a>
            </div>
            <ul class="nav-links">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#education">Education</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <button id="theme-toggle" type="button" aria-pressed="false">Light Mode</button>
            <button class="menu-button" type="button" aria-label="Toggle navigation" aria-expanded="false">&#9776;</button>
        </nav>
    </header>

    <main>
        <?php include __DIR__ . "/sections/home.php"; ?>
        <?php include __DIR__ . "/sections/about.php"; ?>
        <?php include __DIR__ . "/sections/education.php"; ?>
        <?php include __DIR__ . "/sections/skills.php"; ?>
        <?php include __DIR__ . "/sections/services.php"; ?>
        <?php include __DIR__ . "/sections/projects.php"; ?>
        <?php include __DIR__ . "/sections/contact.php"; ?>
    </main>

    <footer>
        <p>Copyright &copy; <?= date("Y") ?> MyPortfolio. All Rights Reserved.</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
