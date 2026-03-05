<?php

require __DIR__ . '/../autoload.php';

class Voorstelling extends Database
{

    public function getByFilmId($filmId)
    {
        $stmt = $this->conn->prepare("
            SELECT v.id, v.datum, v.tijd, z.naam AS zaal
            FROM voorstellingen v
            JOIN zalen z ON v.zaal_id = z.id
            WHERE v.film_id = ?
            ORDER BY v.datum, v.tijd
        ");
        $stmt->execute([$filmId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT v.id, v.datum, v.tijd, z.naam AS zaal
            FROM voorstellingen v
            JOIN zalen z ON v.zaal_id = z.id
            WHERE v.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

