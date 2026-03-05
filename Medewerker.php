<?php
require_once __DIR__ . '/../autoload.php';

class Medewerker extends Database
{
    public function functieToevoegen($naam)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO functies (naam) VALUES (?)");
            return $stmt->execute([$naam]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function bekijkMedewerker($id)
    {
        try {
            $stmt = $this->conn->prepare(
                "SELECT m.*, f.naam AS functie FROM medewerkers m LEFT JOIN functies f ON m.functie_id = f.id WHERE m.id = ?"
            );
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function voegMedewerkerToe($naam, $functie_id = null)
    {
        try {

            $functie_id = (!empty($functie_id) && $functie_id > 0) ? $functie_id : null;
            $stmt = $this->conn->prepare("INSERT INTO medewerkers (naam, functie_id) VALUES (?, ?)");
            return $stmt->execute([$naam, $functie_id]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function wijzigFunctie($functieId, $naam)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE functies SET naam = ? WHERE id = ?");
            return $stmt->execute([$naam, $functieId]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function verwijderMedewerker($id)
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM medewerkers WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function toonAlleMedewerkers()
    {
        try {
            $stmt = $this->conn->query("SELECT m.*, f.naam AS functie FROM medewerkers m LEFT JOIN functies f ON m.functie_id = f.id");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }
}


