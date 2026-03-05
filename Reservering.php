<?php

require_once __DIR__ . '/autoload.php';

class Reservering extends Database
{
    public function plaats($gebruikerId, $voorstellingId, $aantal)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO reserveringen (gebruiker_id, voorstelling_id, aantal_tickets)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$gebruikerId, $voorstellingId, $aantal]);
    }

  
    public function getByGebruiker($gebruikerId)
    {
        $stmt = $this->conn->prepare("
            SELECT 
                r.id,
                f.titel,
                v.datum,
                v.tijd,
                z.naam AS zaal,
                r.aantal_tickets,
                r.status
            FROM reserveringen r
            JOIN voorstellingen v ON r.voorstelling_id = v.id
            JOIN films f ON v.film_id = f.id
            JOIN zalen z ON v.zaal_id = z.id
            WHERE r.gebruiker_id = ?
            ORDER BY r.gemaakt_op DESC
        ");
        $stmt->execute([$gebruikerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function updateTickets($reserveringId, $aantal)
    {
        $stmt = $this->conn->prepare("
            UPDATE reserveringen
            SET aantal_tickets = ?
            WHERE id = ?
        ");
        $stmt->execute([$aantal, $reserveringId]);
    }

  
    public function annuleer($reserveringId)
    {
        $stmt = $this->conn->prepare("
            UPDATE reserveringen
            SET status = 'geannuleerd'
            WHERE id = ?
        ");
        $stmt->execute([$reserveringId]);
    }



}






?>