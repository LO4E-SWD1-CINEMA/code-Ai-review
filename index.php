<?php
require 'verwerk.php';

$filmObj = new Film();
$filmsResult = $filmObj->getAll(10);


if(!$filmsResult) die("Geen films gevonden.");
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Films</title>
</head>
<body>

<?php include 'header.php'; ?>

<main class="film-container">
    <?php foreach($filmsResult as $film): 
        $imagePath = !empty($film['afbeelding']) ? "images/" . $film['afbeelding'] : "images/default.jpg";
    ?>
        <div class="film-card">
            <a href="film.php?id=<?php echo $film['id']; ?>">
                <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($film['titel']); ?>" class="film-image">
                <span class="film-title"><?php echo htmlspecialchars($film['titel']); ?></span>
            </a>
        </div>
    <?php endforeach; ?>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
