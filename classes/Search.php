<?php
require __DIR__ . '/../autoload.php';

class Search extends Database {
    public function searchMovies($keyword, $genre = null, $min = null, $max = null) {
        $sql = "SELECT * FROM films WHERE (titel LIKE :kw OR beschrijving LIKE :kw)";
        $params = [':kw' => "%$keyword%"];

        if ($genre) {
            $sql .= " AND genre = :genre";
            $params[':genre'] = $genre;
        }

        if ($min) {
            $sql .= " AND duur >= :min";
            $params[':min'] = $min;
        }

        if ($max) {
            $sql .= " AND duur <= :max";
            $params[':max'] = $max;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

$keyword = $_GET['keyword'] ?? '';
$genre = $_GET['genre'] ?? null;
$min = $_GET['minDuration'] ?? null;
$max = $_GET['maxDuration'] ?? null;

$search = new Search();
$results = $search->searchMovies($keyword, $genre, $min, $max);

if (!empty($results)) {
    foreach ($results as $movie) {
        echo "<div class='movie'>
                <h3><a href='film.php?id={$movie['id']}'>{$movie['titel']}</a></h3>
                <p>{$movie['beschrijving']}</p>
              </div>";
    }
} else {
    echo "<div class='no-results'>No results found.</div>";
}
?>
