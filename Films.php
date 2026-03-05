<?php
require_once "autoload.php";
require_once "header.php";

require_once "filmbeheer.php"; // FilmManager

$filmManager = new FilmManager();

// --- STEP 1: Seed original movies if they don't exist ---
$originalMovies = [
    ['Film_naam' => 'Barbie', 'locatie' => 'Bioscoop 1', 'datum' => '2026-01-20', 'genre' => 'Familie', 'zaal' => 'A', 'image' => 'barbie.jpg'],
    ['Film_naam' => 'Oppenheimer', 'locatie' => 'Bioscoop 2', 'datum' => '2026-02-01', 'genre' => 'Drama', 'zaal' => 'B', 'image' => 'oppenheimer.jpg'],
];

foreach ($originalMovies as $movie) {
    $exists = $filmManager->conn->prepare("SELECT COUNT(*) FROM film_info WHERE Film_naam = ?");
    $exists->execute([$movie['Film_naam']]);
    
    if ($exists->fetchColumn() == 0) {
        $stmt = $filmManager->conn->prepare("
            INSERT INTO film_info (Film_naam, locatie, datum, genre, zaal, image) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $movie['Film_naam'],
            $movie['locatie'],
            $movie['datum'],
            $movie['genre'],
            $movie['zaal'],
            $movie['image'] // just filename, no "Images/" prefix
        ]);
    }
}


// --- STEP 2: Fetch all films (original + admin-added) ---
$filmsArray = $filmManager->getAllFilms();

// --- STEP 3: Convert to FilmsCrud class so filmBox() works ---
$Films = [];
foreach ($filmsArray as $row) {
    $Films[] = new FilmsCrud(
        $row['Film_naam'],
        $row['Film_id'],
        $row['genre'],
        $row['locatie'],
        $row['datum'],
        $row['image']
    );
}
?>

<h1 id="films-title" class="fp-films-title admin-title">Upcoming Films <span class="year-2026">2026</span></h1>
<div id="films-list" class="A_admin_container A_films_grid fp-films-container">
    <?php foreach ($Films as $film) {
        $film->filmBox(); // uses your existing layout
    } ?>
</div>
