<?php
require_once __DIR__ . '/../autoload.php';

class Zaal extends Database
{
    public function maakZaal($naam, $aantalPlaatsen)
    {

        $variants = [
            'aantal_plaatsen',
            'aantalPlaatsen'
        ];

        foreach ($variants as $col) {
            try {
                $sql = "INSERT INTO zalen (naam, $col) VALUES (?, ?)";
                $stmt = $this->conn->prepare($sql);
                if ($stmt->execute([$naam, $aantalPlaatsen])) return true;
            } catch (\PDOException $e) {
      
                continue;
            }
        }

   
        try {
            $stmt = $this->conn->prepare("INSERT INTO zalen (naam) VALUES (?)");
            return $stmt->execute([$naam]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function bekijkZaal($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM zalen WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function wijzigZaal($id, $naam, $aantalPlaatsen)
    {
        $variants = [
            'aantal_plaatsen',
            'aantalPlaatsen'
        ];

        foreach ($variants as $col) {
            try {
                $sql = "UPDATE zalen SET naam = ?, $col = ? WHERE id = ?";
                $stmt = $this->conn->prepare($sql);
                if ($stmt->execute([$naam, $aantalPlaatsen, $id])) return true;
            } catch (\PDOException $e) {
                continue;
            }
        }

   
        try {
            $stmt = $this->conn->prepare("UPDATE zalen SET naam = ? WHERE id = ?");
            return $stmt->execute([$naam, $id]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function verwijderZaal($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM zalen WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function toonAlleZalen()
    {
        $stmt = $this->conn->query("SELECT * FROM zalen");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
