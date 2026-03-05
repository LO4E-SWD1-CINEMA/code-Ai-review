<?php

class Locatie extends Database
{
    public function getReserveringenPerZaal()
    {
        $sql = "
            SELECT 
                z.id AS zaal_id,
                z.naam AS zaal_naam,
                COUNT(r.id) AS totaal_reserveringen
            FROM zalen z
            LEFT JOIN voorstellingen v ON v.zaal_id = z.id
            LEFT JOIN reserveringen r ON r.voorstelling_id = v.id
            GROUP BY z.id, z.naam
            ORDER BY z.naam ASC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
}
