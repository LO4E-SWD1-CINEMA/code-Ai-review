<?php if (!isset($_SESSION)) session_start(); ?>
<link rel="stylesheet" href="style.css">

<header class="cinema-header">
  <nav class="nav-main">


    <div class="nav-left">
      <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <a href="index.php" class="brand">Home</a>
        <a href="Films.php">Films:  2026</a>
        <a href="locaties.php">Locaties</a>
      <?php else: ?>
        <a href="index.php" class="brand">Home</a>
        <a href="Films.php">Films:  2026</a>
        <?php if (isset($_SESSION['id'])): ?>
          <a href="MijnReserveringenFront.php">Mijn reserveringen</a>

        <?php endif; ?>
      <?php endif; ?>
    </div>

    <div class="nav-right">
      <a href="searchFront.php" class="icon-link">
        <i class="fas fa-search"></i>
      </a>

      <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <a href="adminpPAGE.php">Admin Panel</a>
      <?php endif; ?>

      <?php if (isset($_SESSION['id'])): ?>
        <span>Welkom, <?= htmlspecialchars($_SESSION['naam']) ?></span>
        <a href="logout.php">Uitloggen</a>
      <?php else: ?>
        <a href="login.php">Log in</a>
      <?php endif; ?>
    </div>

  </nav>
</header>
