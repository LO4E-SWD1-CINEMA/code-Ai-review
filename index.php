<?php
require 'autoload.php';

$filmObj = new Film();
$filmsResult = $filmObj->getAll(49);

if (!$filmsResult) die("Geen films gevonden.");


$sections = [
    'New Releases' => array_slice($filmsResult, 0, 10),
    'Popular' => array_slice($filmsResult, 10, 10),
    'Trending' => array_slice($filmsResult, 20, 10),
    'Recommended' => array_slice($filmsResult, 30, 10),
];
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="Images/conifav.png" type="image/png">
    <title>Films</title>

</head>

<body id="ha_body">

    <?php include 'header.php'; ?>



    <div id="ha_banner">
        <div class="ha_banner-overlay">
            <h1 class="ha_banner-title">Welkom bij Luxora Cinema</h1>
            <p class="ha_banner-subtitle">Ontdek de nieuwste films, populaire hits en trending favorieten!</p>
            <a href="login.php" class="ha_banner-button">Log in</a>
        </div>
    </div>

    <div id="ha_main">
        <?php foreach ($sections as $section => $films): ?>
            <section class="ha_film-section">
                <h2 class="ha_section-title"><?php echo $section; ?></h2>
                <div class="ha_film-row">
                    <?php foreach ($films as $film):
                        $imagePath = !empty($film['afbeelding']) ? "images/" . $film['afbeelding'] : "images/default.jpg";
                    ?>
                        <div class="ha_film-card">
                            <a href="film.php?id=<?php echo $film['id']; ?>">
                                <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($film['titel']); ?>" class="ha_film-image">
                                <span class="ha_film-title"><?php echo htmlspecialchars($film['titel']); ?></span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <hr class="ha_section-divider">
            </section>
        <?php endforeach; ?>
    </div>

    <?php include 'footer.php'; ?>

</body>

</html>