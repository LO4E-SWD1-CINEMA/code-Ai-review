<?php


require_once 'autoload.php';

class FilmManager extends Auth
{

    private function isAdmin()
    {
        return ($_SESSION['rol'] ?? '') === 'admin';
    }

    private function uploadImage($file)
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return null;

        $safeName = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
        $folder = __DIR__ . "/Images/";
        if (!is_dir($folder)) mkdir($folder, 0755, true);

        $fullPath = $folder . $safeName;
        if (move_uploaded_file($file['tmp_name'], $fullPath)) {
            return $safeName; // <-- store only the filename
        }
        return null;
    }


    public function createFilm($naam, $locatie, $datum, $genre, $zaal, $file)
    {
        if (!$this->isAdmin()) return "Niet toegestaan.";

        $naam = trim($naam);
        if ($naam === '') return "Titel is verplicht.";

        $locatie = $this->cleanInput($locatie);
        $datum = $this->cleanInput($datum);
        $genre = $this->cleanInput($genre);
        $zaal = $this->cleanInput($zaal);

        $image = $this->uploadImage($file) ?? "Images/default.jpg";

        $stmt = $this->conn->prepare("
            INSERT INTO film_info (Film_naam, locatie, datum, genre, image, zaal)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$naam, $locatie, $datum, $genre, $image, $zaal]);
    }

    public function getAllFilms()
    {
        return $this->conn->query("SELECT * FROM film_info ORDER BY Film_id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteFilm($id)
    {
        if (!$this->isAdmin()) return "Niet toegestaan.";

        $stmt = $this->conn->prepare("SELECT image FROM film_info WHERE Film_id = ?");
        $stmt->execute([$id]);
        $film = $stmt->fetch();

        if ($film && $film['image'] !== "Images/default.jpg") {
            $path = __DIR__ . "/" . $film['image'];
            if (file_exists($path)) unlink($path);
        }

        $del = $this->conn->prepare("DELETE FROM film_info WHERE Film_id = ?");
        return $del->execute([$id]);
    }

    // Hulpmethode om invoer op te schonen

    private function cleanInput($input)
    {
        $input = trim($input);
        return ($input === '') ? null : $input;
    }


    public function updateFilm($id, $naam, $locatie, $datum, $genre, $zaal, $file)
    {
        if (!$this->isAdmin()) return "Niet toegestaan.";


        $locatie = $this->cleanInput($locatie);
        $datum = $this->cleanInput($datum);
        $genre = $this->cleanInput($genre);
        $zaal = $this->cleanInput($zaal);
        // -------------------------------------------------------------------------

        // nieuwe afbeelding?
        $newImage = $this->uploadImage($file);

        if ($newImage) {
            $sql = "UPDATE film_info SET Film_naam=?, locatie=?, datum=?, genre=?, zaal=?, image=? WHERE Film_id=?";
            // Let op: Hier gebruik je de reeds opgeschoonde variabelen.
            $params = [$naam, $locatie, $datum, $genre, $zaal, $newImage, $id];
        } else {
            $sql = "UPDATE film_info SET Film_naam=?, locatie=?, datum=?, genre=?, zaal=? WHERE Film_id=?";
            // Let op: Hier gebruik je de reeds opgeschoonde variabelen.
            $params = [$naam, $locatie, $datum, $genre, $zaal, $id];
        }

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
}
