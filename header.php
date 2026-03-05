<?php if (!isset($_SESSION)) session_start(); ?>
<link rel="stylesheet" href="css/style.css">

<header>
    <nav>
        <a href="index.php">Home</a>
        <?php if (isset($_SESSION['id'])): ?>
            <!-- Ingelogd -->
            <span>Welkom, <?= htmlspecialchars($_SESSION['naam']) ?></span>
            <a href="klant.php">Mijn Profiel</a>
            <a href="Films.php">Films</a>
            <?php if ($_SESSION['rol'] === 'admin'): ?>
                <a href="admin.php">Admin Panel</a>
            <?php endif; ?>
            <a href="logout.php">Uitloggen</a>
        <?php else: ?>
            <!-- Niet ingelogd -->
            <a href="login.php">Login</a>
            <a href="register.php">Registreer</a>
        <?php endif; ?>
    </nav>
</header>