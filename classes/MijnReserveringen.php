<?php
require_once 'autoload.php';


class MijnReserveringen extends Database
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getByUserId($userId)
    {
        $stmt = $this->conn->prepare("
            SELECT 
                r.id AS reservering_id,
                f.titel AS film_titel,
                v.datum AS voorstelling_datum,
                v.tijd AS voorstelling_tijd,
                r.aantal_tickets,
                r.status
            FROM reserveringen r
            JOIN voorstellingen v ON r.voorstelling_id = v.id
            JOIN films f ON v.film_id = f.id
            WHERE r.gebruiker_id = ?
            ORDER BY r.gemaakt_op DESC
        ");

        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
