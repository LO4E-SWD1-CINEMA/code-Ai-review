<?php
require_once 'database.php';
require_once 'film.php';

class FilmDB extends Database {
    public function getAllFilms() {
        $stmt = $this->conn->query("SELECT * FROM film_info"); // <--- HIER AANGEPAST
        $films = [];
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            $films[] = new class_Film(
                $row['Film_naam'],
                $row['Film_id'],
                $row['genre'],
                $row['locatie'],
                $row['datum'],
                $row['image']
            );
        }
        return $films;
    }
}

$filmDB = new FilmDB();
$Films = $filmDB->getAllFilms();
?>


<?php include 'header.php';
?>


<h1 class="fp-films-title">Onze Films</h1>

<div class="fp-films-container">
    <?php foreach ($Films as $film) { $film->filmBox(); } ?>
</div>

